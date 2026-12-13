<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@tracker.com',
                'role' => 'admin',
            ],
            [
                'name' => 'Developer',
                'email' => 'dev@tracker.com',
                'role' => 'developer',
            ],
            [
                'name' => 'Developer Two',
                'email' => 'dev2@tracker.com',
                'role' => 'developer',
            ],
            [
                'name' => 'Reporter',
                'email' => 'user@tracker.com',
                'role' => 'reporter',
            ],
            [
                'name' => 'Reporter Two',
                'email' => 'user2@tracker.com',
                'role' => 'reporter',
            ],
            [
                'name' => 'Reporter Three',
                'email' => 'user3@tracker.com',
                'role' => 'reporter',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => 'password',
                    'role' => $user['role'],
                    'email_verified_at' => now(),
                ]
            );
        }

        $reporters = User::where('role', 'reporter')->pluck('id')->all();
        $developers = User::where('role', 'developer')->pluck('id')->all();
        $categories = Category::pluck('name')->all();

        if ($categories === []) {
            $categories = Ticket::CATEGORIES;
        }

        $priorities = ['Low', 'Medium', 'High'];
        $statuses = ['Open', 'In Progress', 'Resolved'];

        $sampleTitles = [
            'Login button unresponsive on Safari mobile',
            'CSV export times out on large ticket lists',
            'VPN client disconnects every 15 minutes',
            'Printer queue stuck on third-floor network',
            'Password reset email link expires too quickly',
            'Dashboard chart overlaps legend on 1024px screens',
            'Database connection pool exhausted during peak load',
            'Two-factor authentication code rejected intermittently',
            'Keyboard shortcut Ctrl+K conflicts with browser search',
            'Laptop dock HDMI output flickers after sleep',
            'API rate limiter returns 500 instead of 429',
            'Pagination loses active filter on page 2',
        ];

        $sampleNotes = [
            'Reproduced on staging environment. Investigating root cause.',
            'Deployed patch to QA branch; ready for retest.',
            'Verified fix on Chrome and Firefox. Closing ticket.',
            'Logs show intermittent timeout from upstream gateway.',
        ];

        foreach ($sampleTitles as $index => $title) {
            $status = $statuses[array_rand($statuses)];
            $assigneeId = $status === 'Open' && $index % 2 === 0
                ? null
                : $developers[array_rand($developers)];

            $ticket = Ticket::firstOrCreate(
                ['Title' => $title],
                [
                    'user_id' => $reporters[array_rand($reporters)],
                    'assigned_to' => $assigneeId,
                    'Description' => "Steps to reproduce:\n1. Navigate to the affected module.\n2. Perform the standard action.\n3. Observe the unexpected behavior.\n\nExpected: Operation completes cleanly without errors.",
                    'Category' => $categories[array_rand($categories)],
                    'Priority' => $priorities[array_rand($priorities)],
                    'Status' => $status,
                ]
            );

            if ($ticket->wasRecentlyCreated && $developers !== []) {
                TicketComment::create([
                    'ticket_id' => $ticket->id,
                    'user_id' => $developers[array_rand($developers)],
                    'comment' => $sampleNotes[array_rand($sampleNotes)],
                ]);
            }
        }
    }
}
