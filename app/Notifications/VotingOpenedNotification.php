<?php

namespace App\Notifications;

use App\Models\Election;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class VotingOpenedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Election $election
    ) {}

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'title' => 'Pemilihan Dibuka!',
            'message' => "Pemilihan {$this->election->title} telah dibuka. Segera berikan suara Anda!",
            'election_id' => $this->election->id,
            'election_title' => $this->election->title,
            'start_date' => $this->election->start_date->format('d M Y H:i'),
            'end_date' => $this->election->end_date->format('d M Y H:i'),
            'url' => '/voting',
        ];
    }
}
