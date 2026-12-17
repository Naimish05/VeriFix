<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TicketSystemTest extends TestCase
{
    use RefreshDatabase;

    // ==========================================
    // 1. GUEST & AUTHENTICATION TESTS
    // ==========================================

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/tickets')->assertRedirect('/login');
        $this->get('/tickets/create')->assertRedirect('/login');
    }

    // ==========================================
    // 2. REPORTER ROLE PERMISSIONS & IDOR TESTS
    // ==========================================

    public function test_reporter_can_create_ticket_with_forced_open_status(): void
    {
        $reporter = User::factory()->create(['role' => 'reporter']);

        $response = $this->actingAs($reporter)->post('/tickets', [
            'Title' => 'Login API returns 500 error',
            'Description' => 'Occurs when password has special characters.',
            'Category' => 'Software',
            'Priority' => 'High',
            'Status' => 'Resolved', // Bypass કરવાનો પ્રયાસ
        ]);

        $response->assertRedirect(route('tickets.index'));
        $this->assertDatabaseHas('Tickets', [
            'user_id' => $reporter->id,
            'Title' => 'Login API returns 500 error',
            'Status' => 'Open', // Status ફરજિયાત 'Open' જ રહેવું જોઈએ
        ]);
    }

    public function test_reporter_can_only_view_own_tickets_in_index_and_show(): void
    {
        $reporter1 = User::factory()->create(['role' => 'reporter']);
        $reporter2 = User::factory()->create(['role' => 'reporter']);

        $ticket1 = Ticket::create([
            'user_id' => $reporter1->id,
            'Title' => 'Reporter 1 Ticket',
            'Description' => 'My own issue',
            'Category' => 'Software',
            'Priority' => 'Low',
            'Status' => 'Open',
        ]);

        $ticket2 = Ticket::create([
            'user_id' => $reporter2->id,
            'Title' => 'Reporter 2 Secret Ticket',
            'Description' => 'Another user issue',
            'Category' => 'Network',
            'Priority' => 'High',
            'Status' => 'Open',
        ]);

        // Index પેજ પર ફક્ત પોતાની ટિકિટ દેખાવી જોઈએ
        $indexResponse = $this->actingAs($reporter1)->get('/tickets');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Reporter 1 Ticket');
        $indexResponse->assertDontSee('Reporter 2 Secret Ticket');

        // પોતાની ટિકિટનું detail પેજ ખુલવું જોઈએ (200)
        $this->actingAs($reporter1)->get("/tickets/{$ticket1->id}")->assertStatus(200);

        // બીજાની ટિકિટનું detail પેજ 403 આપવું જોઈએ
        $this->actingAs($reporter1)->get("/tickets/{$ticket2->id}")->assertStatus(403);
    }

    public function test_reporter_cannot_edit_delete_or_comment_on_others_ticket(): void
    {
        $owner = User::factory()->create(['role' => 'reporter']);
        $intruder = User::factory()->create(['role' => 'reporter']);

        $ticket = Ticket::create([
            'user_id' => $owner->id,
            'Title' => 'Owner Ticket',
            'Description' => 'Details',
            'Category' => 'Hardware',
            'Priority' => 'Medium',
            'Status' => 'Open',
        ]);

        $this->actingAs($intruder)->get("/tickets/{$ticket->id}/edit")->assertStatus(403);
        $this->actingAs($intruder)->put("/tickets/{$ticket->id}", [
            'Title' => 'Hacked',
            'Description' => 'Hacked',
            'Category' => 'Hardware',
            'Priority' => 'Low',
            'Status' => 'Resolved',
        ])->assertStatus(403);
        $this->actingAs($intruder)->delete("/tickets/{$ticket->id}")->assertStatus(403);
        $this->actingAs($intruder)->post("/tickets/{$ticket->id}/comments", [
            'comment' => 'Unauthorized comment',
        ])->assertStatus(403);
    }

    public function test_reporter_can_update_own_ticket_but_assigned_to_is_ignored(): void
    {
        $reporter = User::factory()->create(['role' => 'reporter']);
        $developer = User::factory()->create(['role' => 'developer']);

        $ticket = Ticket::create([
            'user_id' => $reporter->id,
            'Title' => 'Initial Title',
            'Description' => 'Initial Desc',
            'Category' => 'Software',
            'Priority' => 'Low',
            'Status' => 'Open',
        ]);

        $this->actingAs($reporter)->put("/tickets/{$ticket->id}", [
            'Title' => 'Updated Title',
            'Description' => 'Updated Desc',
            'Category' => 'Network',
            'Priority' => 'High',
            'Status' => 'In Progress',
            'assigned_to' => $developer->id, // Reporter જાતે assign ન કરી શકે
        ])->assertRedirect(route('tickets.index'));

        $this->assertDatabaseHas('Tickets', [
            'id' => $ticket->id,
            'Title' => 'Updated Title',
            'Priority' => 'High',
            'assigned_to' => null, // assigned_to ignore થવું જોઈએ
        ]);
    }

    // ==========================================
    // 3. DEVELOPER ROLE PERMISSIONS TESTS
    // ==========================================

    public function test_developer_can_only_edit_assigned_tickets_and_only_status_field(): void
    {
        $reporter = User::factory()->create(['role' => 'reporter']);
        $assignedDev = User::factory()->create(['role' => 'developer']);
        $otherDev = User::factory()->create(['role' => 'developer']);

        $ticket = Ticket::create([
            'user_id' => $reporter->id,
            'assigned_to' => $assignedDev->id,
            'Title' => 'Original Bug Title',
            'Description' => 'Original Bug Desc',
            'Category' => 'Software',
            'Priority' => 'High',
            'Status' => 'Open',
        ]);

        // Unassigned developer ને 403 મળવું જોઈએ
        $this->actingAs($otherDev)->get("/tickets/{$ticket->id}/edit")->assertStatus(403);
        $this->actingAs($otherDev)->put("/tickets/{$ticket->id}", [
            'Status' => 'Resolved',
        ])->assertStatus(403);

        // Assigned developer ફક્ત Status બદલી શકે, Title નહીં
        $this->actingAs($assignedDev)->put("/tickets/{$ticket->id}", [
            'Title' => 'Developer Changed Title',
            'Status' => 'Resolved',
        ])->assertRedirect(route('tickets.index'));

        $this->assertDatabaseHas('Tickets', [
            'id' => $ticket->id,
            'Title' => 'Original Bug Title', // અકબંધ રહેવું જોઈએ
            'Status' => 'Resolved', // અપડેટ થવું જોઈએ
        ]);

        // Developer કોઈપણ ટિકિટ delete ન કરી શકે (403)
        $this->actingAs($assignedDev)->delete("/tickets/{$ticket->id}")->assertStatus(403);
    }

    public function test_developer_can_comment_on_any_ticket(): void
    {
        $reporter = User::factory()->create(['role' => 'reporter']);
        $developer = User::factory()->create(['role' => 'developer']);

        $ticket = Ticket::create([
            'user_id' => $reporter->id,
            'Title' => 'Need investigation',
            'Description' => 'Check logs',
            'Category' => 'Software',
            'Priority' => 'Medium',
            'Status' => 'Open',
        ]);

        $this->actingAs($developer)->post("/tickets/{$ticket->id}/comments", [
            'comment' => 'Looking into the server logs now.',
        ])->assertRedirect(route('tickets.show', $ticket));

        $this->assertDatabaseHas('ticket_comments', [
            'ticket_id' => $ticket->id,
            'user_id' => $developer->id,
            'comment' => 'Looking into the server logs now.',
        ]);
    }

    // ==========================================
    // 4. ADMIN ROLE & AUTO-AUDIT COMMENT TESTS
    // ==========================================

    public function test_admin_can_assign_edit_all_fields_and_delete_any_ticket(): void
    {
        $reporter = User::factory()->create(['role' => 'reporter']);
        $developer = User::factory()->create(['role' => 'developer']);
        $admin = User::factory()->create(['role' => 'admin']);

        $ticket = Ticket::create([
            'user_id' => $reporter->id,
            'Title' => 'User Ticket',
            'Description' => 'User Desc',
            'Category' => 'Hardware',
            'Priority' => 'Low',
            'Status' => 'Open',
        ]);

        // Admin બધા ફિલ્ડ્સ અને assigned_to અપડેટ કરી શકે
        $this->actingAs($admin)->put("/tickets/{$ticket->id}", [
            'Title' => 'Admin Updated Ticket',
            'Description' => 'Admin Updated Desc',
            'Category' => 'Network',
            'Priority' => 'High',
            'Status' => 'In Progress',
            'assigned_to' => $developer->id,
        ])->assertRedirect(route('tickets.index'));

        $this->assertDatabaseHas('Tickets', [
            'id' => $ticket->id,
            'Title' => 'Admin Updated Ticket',
            'Priority' => 'High',
            'Status' => 'In Progress',
            'assigned_to' => $developer->id,
        ]);

        // Status/Priority/assigned_to બદલાતા auto-audit comment બનવી જોઈએ
        $this->assertDatabaseHas('ticket_comments', [
            'ticket_id' => $ticket->id,
            'user_id' => $admin->id,
        ]);

        // Admin ટિકિટ delete કરી શકે
        $this->actingAs($admin)->delete("/tickets/{$ticket->id}")
            ->assertRedirect(route('tickets.index'));

        $this->assertDatabaseMissing('Tickets', ['id' => $ticket->id]);
    }

    // ==========================================
    // 5. VALIDATION & FILTERING TESTS
    // ==========================================

    public function test_ticket_validation_fails_for_invalid_inputs(): void
    {
        $reporter = User::factory()->create(['role' => 'reporter']);

        $response = $this->actingAs($reporter)->post('/tickets', [
            'Title' => '', // Required
            'Description' => '', // Required
            'Category' => 'InvalidCategory', // Not in categories table
            'Priority' => 'Urgent', // Not in Low,Medium,High
        ]);

        $response->assertSessionHasErrors(['Title', 'Description', 'Category', 'Priority']);
    }

    public function test_search_and_filters_work_for_developer(): void
    {
        $reporter = User::factory()->create(['role' => 'reporter']);
        $developer = User::factory()->create(['role' => 'developer']);

        Ticket::create([
            'user_id' => $reporter->id,
            'assigned_to' => $developer->id,
            'Title' => 'VPN Connection Drop',
            'Description' => 'Drops every 10 mins',
            'Category' => 'Network',
            'Priority' => 'High',
            'Status' => 'Open',
        ]);

        Ticket::create([
            'user_id' => $reporter->id,
            'assigned_to' => null,
            'Title' => 'Keyboard Key Broken',
            'Description' => 'Spacebar stuck',
            'Category' => 'Hardware',
            'Priority' => 'Low',
            'Status' => 'Resolved',
        ]);

        $response = $this->actingAs($developer)
            ->get('/tickets?search=VPN&Status=Open&Priority=High&Category=Network&assigned_to_me=1');

        $response->assertStatus(200);
        $response->assertSee('VPN Connection Drop');
        $response->assertDontSee('Keyboard Key Broken');
    }

    // ==========================================
    // 7. TICKET ATTACHMENT TESTS
    // ==========================================

    public function test_reporter_can_upload_attachment_when_creating_ticket(): void
    {
        Storage::fake('public');
        $reporter = User::factory()->create(['role' => 'reporter']);
        $file = UploadedFile::fake()->image('bug-screenshot.png');

        $response = $this->actingAs($reporter)->post('/tickets', [
            'Title' => 'Broken Layout on Mobile',
            'Description' => 'Buttons overlap on 375px screen.',
            'Category' => 'UI/UX',
            'Priority' => 'High',
            'attachment' => $file,
        ]);

        $response->assertRedirect('/tickets');

        $ticket = Ticket::where('Title', 'Broken Layout on Mobile')->firstOrFail();
        $this->assertNotNull($ticket->attachment_path);
        $this->assertSame('bug-screenshot.png', $ticket->attachment_name);
        Storage::disk('public')->assertExists($ticket->attachment_path);

        $this->actingAs($reporter)
            ->get("/tickets/{$ticket->id}")
            ->assertStatus(200)
            ->assertSee('bug-screenshot.png');
    }

    public function test_ticket_rejects_disallowed_attachment_file_type(): void
    {
        Storage::fake('public');
        $reporter = User::factory()->create(['role' => 'reporter']);
        $invalidFile = UploadedFile::fake()->create('exploit.php', 10, 'application/x-php');

        $response = $this->actingAs($reporter)->post('/tickets', [
            'Title' => 'Invalid File Test',
            'Description' => 'Testing file validation.',
            'Category' => 'Security',
            'Priority' => 'Low',
            'attachment' => $invalidFile,
        ]);

        $response->assertSessionHasErrors('attachment');
    }

    public function test_ticket_attachment_can_be_removed_and_cleaned_up_on_delete(): void
    {
        Storage::fake('public');
        $reporter = User::factory()->create(['role' => 'reporter']);
        $file = UploadedFile::fake()->image('initial.png');

        $this->actingAs($reporter)->post('/tickets', [
            'Title' => 'Cleanup Attachment Test',
            'Description' => 'Initial screenshot.',
            'Category' => 'Software',
            'Priority' => 'Medium',
            'attachment' => $file,
        ]);

        $ticket = Ticket::where('Title', 'Cleanup Attachment Test')->firstOrFail();
        $firstPath = $ticket->attachment_path;
        Storage::disk('public')->assertExists($firstPath);

        // Remove attachment on update
        $this->actingAs($reporter)->put("/tickets/{$ticket->id}", [
            'Title' => 'Cleanup Attachment Test',
            'Description' => 'Removed screenshot.',
            'Category' => 'Software',
            'Priority' => 'Medium',
            'Status' => 'Open',
            'remove_attachment' => '1',
        ])->assertRedirect('/tickets');

        $ticket->refresh();
        $this->assertNull($ticket->attachment_path);
        $this->assertNull($ticket->attachment_name);
        Storage::disk('public')->assertMissing($firstPath);

        // Upload new attachment then delete ticket
        $newFile = UploadedFile::fake()->image('second.png');
        $this->actingAs($reporter)->put("/tickets/{$ticket->id}", [
            'Title' => 'Cleanup Attachment Test',
            'Description' => 'Re-attached screenshot.',
            'Category' => 'Software',
            'Priority' => 'Medium',
            'Status' => 'Open',
            'attachment' => $newFile,
        ])->assertRedirect('/tickets');

        $ticket->refresh();
        $secondPath = $ticket->attachment_path;
        Storage::disk('public')->assertExists($secondPath);

        $this->actingAs($reporter)->delete("/tickets/{$ticket->id}")->assertRedirect('/tickets');
        Storage::disk('public')->assertMissing($secondPath);
    }

    // ==========================================
    // 8. STRUCTURED QA FIELDS TESTS
    // ==========================================

    public function test_reporter_can_create_and_view_ticket_with_structured_qa_fields(): void
    {
        $reporter = User::factory()->create(['role' => 'reporter']);

        $response = $this->actingAs($reporter)->post('/tickets', [
            'Title' => 'Checkout Total Mismatch',
            'Description' => 'Discount coupon is applied twice.',
            'environment' => 'Chrome 130 · macOS 15 · Staging',
            'steps_to_reproduce' => "1. Add item to cart\n2. Apply SAVE20\n3. Refresh page",
            'expected_result' => 'Total should be $80.',
            'actual_result' => 'Total shows $60.',
            'Category' => 'Software',
            'Priority' => 'High',
        ]);

        $response->assertRedirect('/tickets');

        $ticket = Ticket::where('Title', 'Checkout Total Mismatch')->firstOrFail();
        $this->assertSame('Chrome 130 · macOS 15 · Staging', $ticket->environment);
        $this->assertSame('Total should be $80.', $ticket->expected_result);
        $this->assertSame('Total shows $60.', $ticket->actual_result);

        $this->actingAs($reporter)
            ->get("/tickets/{$ticket->id}")
            ->assertStatus(200)
            ->assertSee('Chrome 130')
            ->assertSee('Total should be $80.')
            ->assertSee('Total shows $60.');
    }

    public function test_admin_can_update_qa_fields_while_developer_only_updates_status(): void
    {
        $reporter = User::factory()->create(['role' => 'reporter']);
        $developer = User::factory()->create(['role' => 'developer']);
        $admin = User::factory()->create(['role' => 'admin']);

        $ticket = Ticket::create([
            'user_id' => $reporter->id,
            'assigned_to' => $developer->id,
            'Title' => 'QA Fields Auth Test',
            'Description' => 'Testing field permissions.',
            'environment' => 'Firefox 132',
            'steps_to_reproduce' => 'Step 1',
            'expected_result' => 'Expected A',
            'actual_result' => 'Actual A',
            'Category' => 'UI/UX',
            'Priority' => 'Medium',
            'Status' => 'Open',
        ]);

        // Developer can update Status, but QA fields remain unchanged
        $this->actingAs($developer)->put("/tickets/{$ticket->id}", [
            'Status' => 'In Progress',
            'environment' => 'Hacked Env',
            'expected_result' => 'Hacked Expected',
        ])->assertRedirect('/tickets');

        $ticket->refresh();
        $this->assertSame('In Progress', $ticket->Status);
        $this->assertSame('Firefox 132', $ticket->environment);
        $this->assertSame('Expected A', $ticket->expected_result);

        // Admin can update QA fields
        $this->actingAs($admin)->put("/tickets/{$ticket->id}", [
            'Title' => 'QA Fields Auth Test',
            'Description' => 'Updated description.',
            'environment' => 'Safari 18 · iOS',
            'steps_to_reproduce' => 'Updated steps',
            'expected_result' => 'Expected B',
            'actual_result' => 'Actual B',
            'Category' => 'UI/UX',
            'Priority' => 'High',
            'Status' => 'In Progress',
        ])->assertRedirect('/tickets');

        $ticket->refresh();
        $this->assertSame('Safari 18 · iOS', $ticket->environment);
        $this->assertSame('Expected B', $ticket->expected_result);
        $this->assertSame('Actual B', $ticket->actual_result);
    }

    // ==========================================
    // 9. REOPEN WORKFLOW TESTS
    // ==========================================

    public function test_owning_reporter_and_admin_can_reopen_resolved_ticket_and_log_timeline_event(): void
    {
        $reporter = User::factory()->create(['role' => 'reporter']);
        $admin = User::factory()->create(['role' => 'admin']);

        $ticket = Ticket::create([
            'user_id' => $reporter->id,
            'Title' => 'Fix Fails Retest',
            'Description' => 'Still broken on staging.',
            'Category' => 'Software',
            'Priority' => 'High',
            'Status' => 'Resolved',
        ]);

        // Owning reporter reopens with reason
        $this->actingAs($reporter)->post("/tickets/{$ticket->id}/reopen", [
            'reason' => 'Button still freezes on Safari.',
        ])->assertRedirect("/tickets/{$ticket->id}");

        $ticket->refresh();
        $this->assertSame('In Progress', $ticket->Status);
        $this->assertDatabaseHas('ticket_comments', [
            'ticket_id' => $ticket->id,
            'user_id' => $reporter->id,
            'comment' => 'Reopened ticket from "Resolved" to "In Progress" (QA retest failed). Reason: Button still freezes on Safari.',
        ]);

        // Mark resolved again, then Admin reopens via JSON/AJAX
        $ticket->update(['Status' => 'Resolved']);

        $response = $this->actingAs($admin)
            ->postJson("/tickets/{$ticket->id}/reopen");

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'In Progress',
                'message' => 'Ticket Reopened Successfully!',
            ]);

        $ticket->refresh();
        $this->assertSame('In Progress', $ticket->Status);
    }

    public function test_developer_and_other_reporter_cannot_reopen_ticket(): void
    {
        $owner = User::factory()->create(['role' => 'reporter']);
        $otherReporter = User::factory()->create(['role' => 'reporter']);
        $developer = User::factory()->create(['role' => 'developer']);

        $ticket = Ticket::create([
            'user_id' => $owner->id,
            'assigned_to' => $developer->id,
            'Title' => 'Restricted Reopen Test',
            'Description' => 'Only owner or admin can reopen.',
            'Category' => 'Software',
            'Priority' => 'Medium',
            'Status' => 'Resolved',
        ]);

        $this->actingAs($developer)
            ->post("/tickets/{$ticket->id}/reopen")
            ->assertStatus(403);

        $this->actingAs($otherReporter)
            ->post("/tickets/{$ticket->id}/reopen")
            ->assertStatus(403);

        $this->assertSame('Resolved', $ticket->fresh()->Status);
    }

    public function test_cannot_reopen_ticket_that_is_not_resolved(): void
    {
        $reporter = User::factory()->create(['role' => 'reporter']);

        $ticket = Ticket::create([
            'user_id' => $reporter->id,
            'Title' => 'Already Open Ticket',
            'Description' => 'Not resolved yet.',
            'Category' => 'Software',
            'Priority' => 'Low',
            'Status' => 'Open',
        ]);

        $this->actingAs($reporter)
            ->postJson("/tickets/{$ticket->id}/reopen")
            ->assertStatus(422);

        $this->assertSame('Open', $ticket->fresh()->Status);
    }
}

?>