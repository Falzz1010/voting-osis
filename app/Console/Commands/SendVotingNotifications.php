<?php

namespace App\Console\Commands;

use App\Models\Election;
use App\Models\User;
use App\Notifications\VotingOpenedNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendVotingNotifications extends Command
{
    protected $signature = 'voting:notify';
    protected $description = 'Send notifications to students when voting opens';

    public function handle()
    {
        // Get elections that just started (within last hour)
        $elections = Election::where('status', 'active')
            ->where('start_date', '>=', now()->subHour())
            ->where('start_date', '<=', now())
            ->get();

        if ($elections->isEmpty()) {
            $this->info('No new elections to notify about.');
            return 0;
        }

        foreach ($elections as $election) {
            // Get all students (role_id = 3)
            $students = User::where('role_id', 3)->get();
            
            // Send notification to all students
            Notification::send($students, new VotingOpenedNotification($election));
            
            $this->info("Sent notification for: {$election->title} to {$students->count()} students");
        }

        $this->info('Notifications sent successfully!');
        return 0;
    }
}
