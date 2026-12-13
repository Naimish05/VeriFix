<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
}

?>