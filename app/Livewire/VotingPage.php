<?php

namespace App\Livewire;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Vote;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Attributes\On;

class VotingPage extends Component
{
    public $election;
    public $candidates = [];
    public $selectedCandidate = null;
    public $showConfirmation = false;
    public $hasVoted = false;
    public $votedCandidate = null;
    public $timeRemaining = null;
    public $isExpired = false;
    public $notifications = [];
    public $unreadCount = 0;
    
    // Real-time polling interval (5 seconds)
    protected $pollingInterval = 5000;

    public function mount()
    {
        $this->election = Election::where('status', 'active')
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->where('is_locked', false)
            ->first();

        if ($this->election) {
            $this->updateTimeRemaining();
            
            $this->candidates = Candidate::where('election_id', $this->election->id)
                ->where('is_active', true)
                ->orderBy('nomor_urut')
                ->get();

            $existingVote = Vote::where('election_id', $this->election->id)
                ->where('user_id', Auth::id())
                ->first();

            if ($existingVote) {
                $this->hasVoted = true;
                $this->votedCandidate = $existingVote->candidate;
            }
        }
        
        // Load notifications
        $this->loadNotifications();
    }
    
    #[On('refresh-notifications')]
    public function loadNotifications()
    {
        $this->notifications = Auth::user()->notifications()
            ->latest()
            ->take(5)
            ->get();
        $this->unreadCount = Auth::user()->unreadNotifications()->count();
    }
    
    public function refreshNotifications()
    {
        $this->loadNotifications();
        
        // Dispatch browser event untuk debugging
        $this->dispatch('notification-refreshed', [
            'count' => $this->unreadCount,
            'time' => now()->format('H:i:s')
        ]);
    }
    
    public function markAsRead($notificationId)
    {
        Auth::user()->notifications()->where('id', $notificationId)->first()?->markAsRead();
        $this->loadNotifications();
    }
    
    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();
        $this->loadNotifications();
    }

    public function updateTimeRemaining()
    {
        if ($this->election) {
            $endDate = $this->election->end_date;
            $now = now();
            
            if ($now->greaterThan($endDate)) {
                $this->isExpired = true;
                $this->timeRemaining = null;
            } else {
                $this->isExpired = false;
                $diff = $now->diff($endDate);
                
                $this->timeRemaining = [
                    'days' => $diff->d,
                    'hours' => $diff->h,
                    'minutes' => $diff->i,
                    'seconds' => $diff->s,
                ];
            }
        }
    }

    public function selectCandidate($candidateId)
    {
        if ($this->hasVoted) {
            session()->flash('error', 'Anda sudah melakukan voting!');
            return;
        }

        $this->selectedCandidate = $candidateId;
        $this->showConfirmation = true;
    }

    public function confirmVote()
    {
        if ($this->hasVoted) {
            session()->flash('error', 'Anda sudah melakukan voting!');
            return;
        }

        if (!$this->selectedCandidate) {
            session()->flash('error', 'Pilih kandidat terlebih dahulu!');
            return;
        }

        try {
            DB::transaction(function () {
                $token = Str::random(32);

                Vote::create([
                    'election_id' => $this->election->id,
                    'candidate_id' => $this->selectedCandidate,
                    'user_id' => Auth::id(),
                    'voting_token' => $token,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                ]);

                Auth::user()->update([
                    'has_voted' => true,
                    'voted_at' => now(),
                    'voting_token' => $token,
                ]);

                $this->hasVoted = true;
                $this->votedCandidate = Candidate::find($this->selectedCandidate);
            });

            session()->flash('success', 'Terima kasih! Suara Anda berhasil disimpan.');
            $this->showConfirmation = false;
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }

    public function cancelVote()
    {
        $this->selectedCandidate = null;
        $this->showConfirmation = false;
    }

    public function render()
    {
        return view('livewire.voting-page');
    }
}
