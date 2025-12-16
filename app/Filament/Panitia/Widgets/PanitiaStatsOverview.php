<?php

namespace App\Filament\Panitia\Widgets;

use App\Models\User;
use App\Models\Vote;
use App\Models\Election;
use App\Models\Candidate;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PanitiaStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;
    protected int | string | array $columnSpan = 'full';
    
    // Enable polling for real-time updates (every 5 seconds)
    protected ?string $pollingInterval = '5s';

    protected function getStats(): array
    {
        $activeElection = Election::where('status', 'active')->first();
        $totalVoters = User::where('role_id', 3)->count();
        $totalVoted = Vote::when($activeElection, fn($q) => $q->where('election_id', $activeElection->id))->count();
        $participation = $totalVoters > 0 ? round(($totalVoted / $totalVoters) * 100, 2) : 0;
        $candidatesCount = Candidate::when($activeElection, fn($q) => $q->where('election_id', $activeElection->id)->where('is_active', true))->count();

        return [
            Stat::make('Total Pemilih', number_format($totalVoters))
                ->description('Siswa terdaftar dalam sistem')
                ->descriptionIcon('heroicon-m-users')
                ->chart([7, 12, 15, 18, 22, 25, $totalVoters])
                ->color('gray'),
            
            Stat::make('Suara Masuk', number_format($totalVoted))
                ->description($totalVoted > 0 ? 'Sudah memberikan suara' : 'Belum ada yang voting')
                ->descriptionIcon('heroicon-m-check-badge')
                ->chart([0, 2, 5, 10, 15, 20, $totalVoted])
                ->color('success'),
            
            Stat::make('Partisipasi', $participation . '%')
                ->description($participation > 75 ? 'Partisipasi sangat baik!' : ($participation > 50 ? 'Partisipasi cukup baik' : 'Perlu ditingkatkan'))
                ->descriptionIcon('heroicon-m-chart-bar-square')
                ->chart([10, 20, 35, 50, 65, 75, $participation])
                ->color($participation > 75 ? 'success' : ($participation > 50 ? 'warning' : 'danger')),
            
            Stat::make('Kandidat Aktif', number_format($candidatesCount))
                ->description($candidatesCount > 0 ? 'Kandidat yang terdaftar' : 'Belum ada kandidat')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('amber'),
        ];
    }
}
