<?php

namespace App\Filament\Panitia\Widgets;

use App\Models\Candidate;
use App\Models\Election;
use Filament\Widgets\ChartWidget;

class PanitiaVotingChart extends ChartWidget
{
    protected ?string $heading = 'Monitoring Hasil Voting Real-Time';
    protected ?string $description = 'Perolehan suara per kandidat (update otomatis setiap 5 detik) - READ ONLY';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 'full';
    
    // Enable polling for real-time updates (every 5 seconds)
    protected ?string $pollingInterval = '5s';
    
    // Max height for better display
    protected ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $activeElection = Election::where('status', 'active')->first();
        
        if (!$activeElection) {
            return [
                'datasets' => [
                    [
                        'label' => 'Tidak ada pemilihan aktif',
                        'data' => [],
                        'backgroundColor' => [],
                    ],
                ],
                'labels' => [],
            ];
        }

        $candidates = Candidate::where('election_id', $activeElection->id)
            ->where('is_active', true)
            ->withCount('votes')
            ->orderBy('nomor_urut')
            ->get();

        if ($candidates->isEmpty()) {
            return [
                'datasets' => [
                    [
                        'label' => 'Belum ada kandidat',
                        'data' => [],
                        'backgroundColor' => [],
                    ],
                ],
                'labels' => [],
            ];
        }

        $colors = [
            ['bg' => 'rgba(245, 158, 11, 0.7)', 'border' => 'rgb(245, 158, 11)'],
            ['bg' => 'rgba(16, 185, 129, 0.7)', 'border' => 'rgb(16, 185, 129)'],
            ['bg' => 'rgba(99, 102, 241, 0.7)', 'border' => 'rgb(99, 102, 241)'],
            ['bg' => 'rgba(239, 68, 68, 0.7)', 'border' => 'rgb(239, 68, 68)'],
            ['bg' => 'rgba(139, 92, 246, 0.7)', 'border' => 'rgb(139, 92, 246)'],
        ];

        $backgroundColors = [];
        $borderColors = [];
        
        foreach ($candidates as $index => $candidate) {
            $color = $colors[$index % count($colors)];
            $backgroundColors[] = $color['bg'];
            $borderColors[] = $color['border'];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Suara',
                    'data' => $candidates->pluck('votes_count')->toArray(),
                    'backgroundColor' => $backgroundColors,
                    'borderColor' => $borderColors,
                    'borderWidth' => 2,
                    'borderRadius' => 6,
                    'barThickness' => 50,
                ],
            ],
            'labels' => $candidates->map(fn($c) => "No. {$c->nomor_urut} - {$c->nama_ketua}")->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,
            'maintainAspectRatio' => true,
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                ],
                'tooltip' => [
                    'enabled' => true,
                    'backgroundColor' => 'rgba(0, 0, 0, 0.8)',
                    'padding' => 12,
                    'cornerRadius' => 8,
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1,
                        'precision' => 0,
                    ],
                    'grid' => [
                        'display' => true,
                        'color' => 'rgba(0, 0, 0, 0.05)',
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
            'animation' => [
                'duration' => 750,
            ],
        ];
    }
}
