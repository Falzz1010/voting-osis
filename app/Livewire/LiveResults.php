<?php

namespace App\Livewire;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Vote;
use Livewire\Component;

class LiveResults extends Component
{
    public $election;
    public $candidates = [];
    public $totalVotes = 0;
    public $totalVoters = 0;
    public $participationRate = 0;
    
    public function mount()
    {
        $this->loadResults();
    }
    
    public function loadResults()
    {
        // Get active election
        $this->election = Election::where('status', 'active')
            ->orWhere('status', 'completed')
            ->latest()
            ->first();
        
        if ($this->election) {
            // Get candidates with vote counts
            $this->candidates = Candidate::where('election_id', $this->election->id)
                ->where('is_active', true)
                ->withCount('votes')
                ->orderBy('votes_count', 'desc')
                ->get()
                ->map(function ($candidate) {
                    $candidate->percentage = $this->totalVotes > 0 
                        ? round(($candidate->votes_count / $this->totalVotes) * 100, 2)
                        : 0;
                    return $candidate;
                });
            
            // Calculate stats
            $this->totalVotes = Vote::where('election_id', $this->election->id)->count();
            $this->totalVoters = $this->election->election_type === 'osis' ? 50 : 100; // Adjust based on your needs
            $this->participationRate = $this->totalVoters > 0 
                ? round(($this->totalVotes / $this->totalVoters) * 100, 2)
                : 0;
        }
    }
    
    public function refreshResults()
    {
        $this->loadResults();
    }

    public function render()
    {
        return view('livewire.live-results')->layout('components.layouts.public');
    }
}
