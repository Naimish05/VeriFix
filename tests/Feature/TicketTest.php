<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    private function createTicketFor(User $owner, array $overrides = []): Ticket
    {
        return Ticket::create(array_merge([
            'user_id' => $owner->id,
            'Title' => 'Sample Bug Title',
            'Description' => 'Detailed reproduction steps.',
            'Category' => 'Software',
            'Priority' => 'High',
            'Status' => 'Open',
        ], $overrides));
    }

    public function test_guests_cannot_access_tickets_or_dashboard(): void
    {
        $this->get('/tickets')->assertRedirect('/login');
        $this->get('/tickets/create')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_reporter_can_create_ticket_with_pascal_case_fields(): void
    {
        $reporter = User::factory()->create(['role' => 'reporter']);

        $response = $this->actingAs($reporter)->post('/tickets', [
            'Title' => 'Login button unresponsive',
            'Description' => 'Clicking login does nothing on Chrome.',
            'Category' => 'Software',
            'Priority' => 'High',
        ]);

        $response->assertRedirect('/tickets');
        $this->assertDatabaseHas('Tickets', [
            'user_id' => $reporter->id,
            'Title' => 'Login button unresponsive',
            'Category' => 'Software',
            'Priority' => 'High',
            'Status' => 'Open',
        ]);
    }

    public function test_ticket_creation_validates_category_and_priority(): void
    {
        $reporter = User::factory()->create(['role' => 'reporter']);

        $response = $this->actingAs($reporter)->post('/tickets', [
            'Title' => '',
            'Description' => '',
            'Category' => 'InvalidCategory',
            'Priority' => 'Urgent',
        ]);

        $response->assertSessionHasErrors(['Title', 'Description', 'Category', 'Priority']);
    }

    public function test_reporter_only_sees_their_own_tickets_and_cannot_access_others(): void
    {
        $reporterA = User::factory()->create(['role' => 'reporter']);
        $reporterB = User::factory()->create(['role' => 'reporter']);

        $ticketA = $this->createTicketFor($reporterA, ['Title' => 'Reporter A Bug']);
        $ticketB = $this->createTicketFor($reporterB, ['Title' => 'Reporter B Bug']);

        $indexResponse = $this->actingAs($reporterA)->get('/tickets');
        $indexResponse->assertOk();
        $indexResponse->assertSee('Reporter A Bug');
        $indexResponse->assertDontSee('Reporter B Bug');

        $this->actingAs($reporterA)->get("/tickets/{$ticketB->id}")->assertForbidden();
        $this->actingAs($reporterA)->get("/tickets/{$ticketB->id}/edit")->assertForbidden();
        $this->actingAs($reporterA)->put("/tickets/{$ticketB->id}", [
            'Title' => 'Hacked',
            'Description' => 'Hacked',
            'Category' => 'Software',
            'Priority' => 'Low',
            'Status' => 'Open',
        ])->assertForbidden();
        $this->actingAs($reporterA)->delete("/tickets/{$ticketB->id}")->assertForbidden();
        $this->actingAs($reporterA)->post("/tickets/{$ticketB->id}/comments", [
            'comment' => 'Unauthorized comment',
        ])->assertForbidden();

        $this->actingAs($reporterA)->get("/tickets/{$ticketA->id}")->assertOk();
    }

    public function test_reporter_can_update_comment_and_delete_own_ticket(): void
    {
        $reporter = User::factory()->create(['role' => 'reporter']);
        $ticket = $this->createTicketFor($reporter);

        $this->actingAs($reporter)->put("/tickets/{$ticket->id}", [
            'Title' => 'Updated Bug Title',
            'Description' => 'Updated description.',
            'Category' => 'UI/UX',
            'Priority' => 'Medium',
            'Status' => 'In Progress',
        ])->assertRedirect('/tickets');

        $this->assertDatabaseHas('Tickets', [
            'id' => $ticket->id,
            'Title' => 'Updated Bug Title',
            'Category' => 'UI/UX',
            'Priority' => 'Medium',
            'Status' => 'In Progress',
        ]);

        $this->actingAs($reporter)->post("/tickets/{$ticket->id}/comments", [
            'comment' => 'Verified steps on staging.',
        ])->assertRedirect("/tickets/{$ticket->id}");

        $this->assertDatabaseHas('ticket_comments', [
            'ticket_id' => $ticket->id,
            'user_id' => $reporter->id,
            'comment' => 'Verified steps on staging.',
        ]);

        $this->actingAs($reporter)->delete("/tickets/{$ticket->id}")->assertRedirect('/tickets');
        $this->assertDatabaseMissing('Tickets', ['id' => $ticket->id]);
    }

    public function test_developer_can_only_update_status_on_assigned_tickets_and_cannot_delete(): void
    {
        $reporter = User::factory()->create(['role' => 'reporter']);
        $developer = User::factory()->create(['role' => 'developer']);
        $otherDeveloper = User::factory()->create(['role' => 'developer']);

        $assignedTicket = $this->createTicketFor($reporter, [
            'Title' => 'Original Title',
            'Status' => 'Open',
            'assigned_to' => $developer->id,
        ]);

        $unassignedTicket = $this->createTicketFor($reporter, [
            'Title' => 'Unassigned Ticket',
            'Status' => 'Open',
            'assigned_to' => null,
        ]);

        $otherDevTicket = $this->createTicketFor($reporter, [
            'Title' => 'Other Dev Ticket',
            'Status' => 'Open',
            'assigned_to' => $otherDeveloper->id,
        ]);

        // Can view all tickets
        $this->actingAs($developer)->get('/tickets')
            ->assertOk()
            ->assertSee('Original Title')
            ->assertSee('Unassigned Ticket')
            ->assertSee('Other Dev Ticket');

        // Can update Status on their own assigned ticket (other fields ignored)
        $this->actingAs($developer)->put("/tickets/{$assignedTicket->id}", [
            'Title' => 'Attempted Title Change',
            'Status' => 'In Progress',
        ])->assertRedirect('/tickets');

        $this->assertDatabaseHas('Tickets', [
            'id' => $assignedTicket->id,
            'Title' => 'Original Title',
            'Status' => 'In Progress',
        ]);

        $this->assertDatabaseHas('ticket_comments', [
            'ticket_id' => $assignedTicket->id,
            'user_id' => $developer->id,
            'comment' => 'Changed Status from "Open" to "In Progress".',
        ]);

        // Cannot edit or update unassigned or other developer's tickets
        $this->actingAs($developer)->get("/tickets/{$unassignedTicket->id}/edit")->assertForbidden();
        $this->actingAs($developer)->put("/tickets/{$unassignedTicket->id}", ['Status' => 'In Progress'])->assertForbidden();
        $this->actingAs($developer)->get("/tickets/{$otherDevTicket->id}/edit")->assertForbidden();
        $this->actingAs($developer)->put("/tickets/{$otherDevTicket->id}", ['Status' => 'In Progress'])->assertForbidden();

        // Cannot delete any ticket
        $this->actingAs($developer)->delete("/tickets/{$assignedTicket->id}")->assertForbidden();
    }

    public function test_admin_can_assign_ticket_filter_and_delete_any_ticket(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $developer = User::factory()->create(['role' => 'developer', 'name' => 'Dev One']);
        $reporter = User::factory()->create(['role' => 'reporter']);

        $assignedTicket = $this->createTicketFor($reporter, ['Title' => 'Assigned Ticket']);
        $this->createTicketFor($reporter, ['Title' => 'Other Ticket', 'Category' => 'Network']);

        $this->actingAs($admin)->put("/tickets/{$assignedTicket->id}", [
            'Title' => 'Assigned Ticket',
            'Description' => 'Detailed reproduction steps.',
            'Category' => 'Software',
            'Priority' => 'High',
            'Status' => 'Open',
            'assigned_to' => $developer->id,
        ])->assertRedirect('/tickets');

        $this->assertDatabaseHas('Tickets', [
            'id' => $assignedTicket->id,
            'assigned_to' => $developer->id,
        ]);

        $this->assertDatabaseHas('ticket_comments', [
            'ticket_id' => $assignedTicket->id,
            'user_id' => $admin->id,
            'comment' => 'Changed Assignee from Unassigned to Dev One.',
        ]);

        $devFiltered = $this->actingAs($developer)->get('/tickets?assigned_to_me=1');
        $devFiltered->assertOk();
        $devFiltered->assertSee('Assigned Ticket');
        $devFiltered->assertDontSee('Other Ticket');

        $this->actingAs($admin)->delete("/tickets/{$assignedTicket->id}")->assertRedirect('/tickets');
        $this->assertDatabaseMissing('Tickets', ['id' => $assignedTicket->id]);
    }
}
