<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_developer_can_access_assigned_queue_and_sprint_board(): void
    {
        $developer = User::factory()->create(['role' => 'developer']);
        $reporter = User::factory()->create(['role' => 'reporter']);

        Ticket::create([
            'user_id' => $reporter->id,
            'assigned_to' => $developer->id,
            'Title' => 'Assigned Dev Bug',
            'Description' => 'Details',
            'Category' => 'Software',
            'Priority' => 'High',
            'Status' => 'Open',
        ]);

        $this->actingAs($developer)
            ->get('/developer/assigned')
            ->assertOk()
            ->assertSee('Assigned Dev Bug');

        $this->actingAs($developer)
            ->get('/developer/board')
            ->assertOk()
            ->assertSee('Developer Sprint Board');

        $this->actingAs($developer)->get('/my-activity')->assertForbidden();
        $this->actingAs($developer)->get('/bug-guide')->assertForbidden();
    }

    public function test_reporter_can_access_my_activity_and_bug_guide(): void
    {
        $reporter = User::factory()->create(['role' => 'reporter']);
        $developer = User::factory()->create(['role' => 'developer']);

        $ticket = Ticket::create([
            'user_id' => $reporter->id,
            'Title' => 'Reporter Bug',
            'Description' => 'Details',
            'Category' => 'Software',
            'Priority' => 'Medium',
            'Status' => 'In Progress',
        ]);

        TicketComment::create([
            'ticket_id' => $ticket->id,
            'user_id' => $developer->id,
            'comment' => 'Working on a fix.',
        ]);

        $this->actingAs($reporter)
            ->get('/my-activity')
            ->assertOk()
            ->assertSee('Working on a fix.');

        $this->actingAs($reporter)
            ->get('/bug-guide')
            ->assertOk()
            ->assertSee('Bug Reporting Guide');

        $this->actingAs($reporter)->get('/developer/assigned')->assertForbidden();
        $this->actingAs($reporter)->get('/developer/board')->assertForbidden();
    }

    public function test_admin_receives_403_for_developer_and_reporter_specific_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/developer/assigned')->assertForbidden();
        $this->actingAs($admin)->get('/developer/board')->assertForbidden();
        $this->actingAs($admin)->get('/my-activity')->assertForbidden();
        $this->actingAs($admin)->get('/bug-guide')->assertForbidden();
    }
}
