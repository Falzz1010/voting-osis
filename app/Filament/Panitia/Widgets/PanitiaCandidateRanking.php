<?php

namespace App\Filament\Panitia\Widgets;

use App\Models\Candidate;
use App\Models\Election;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PanitiaCandidateRanking extends BaseWidget
{
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';
    
    // Enable polling for real-time updates (every 5 seconds)
    protected ?string $pollingInterval = '5s';

    public function table(Table $table): Table
    {
        return $table
            ->heading('🏆 Ranking Kandidat Real-Time (Monitoring)')
            ->description('Urutan kandidat berdasarkan perolehan suara - READ ONLY')
            ->query(
                Candidate::query()
                    ->whereHas('election', fn($q) => $q->where('status', 'active'))
                    ->where('is_active', true)
                    ->withCount('votes')
                    ->orderByDesc('votes_count')
                    ->orderBy('nomor_urut')
            )
            ->columns([
                Tables\Columns\TextColumn::make('rank')
                    ->label('Peringkat')
                    ->state(function (Tables\Columns\TextColumn $column): string {
                        static $rank = 0;
                        $rank++;
                        
                        $medals = ['🥇', '🥈', '🥉'];
                        if ($rank <= 3) {
                            return $medals[$rank - 1] . ' #' . $rank;
                        }
                        return '#' . $rank;
                    })
                    ->alignCenter()
                    ->weight('bold')
                    ->size('lg'),
                
                Tables\Columns\TextColumn::make('nomor_urut')
                    ->label('No. Urut')
                    ->badge()
                    ->color('amber')
                    ->size('lg')
                    ->alignCenter(),
                
                Tables\Columns\TextColumn::make('nama_ketua')
                    ->label('Nama Ketua')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn(Candidate $record) => $record->nama_wakil)
                    ->icon('heroicon-m-user-circle'),
                
                Tables\Columns\TextColumn::make('kelas_ketua')
                    ->label('Kelas')
                    ->badge()
                    ->color('gray')
                    ->description(fn(Candidate $record) => $record->kelas_wakil),
                
                Tables\Columns\TextColumn::make('votes_count')
                    ->label('Jumlah Suara')
                    ->alignCenter()
                    ->weight('bold')
                    ->size('lg')
                    ->color('success')
                    ->formatStateUsing(fn($state) => number_format($state))
                    ->icon('heroicon-m-check-badge'),
                
                Tables\Columns\TextColumn::make('percentage')
                    ->label('Persentase')
                    ->state(function (Candidate $record): string {
                        $totalVotes = \App\Models\Vote::where('election_id', $record->election_id)->count();
                        if ($totalVotes == 0) return '0%';
                        
                        $percentage = round(($record->votes_count / $totalVotes) * 100, 2);
                        return $percentage . '%';
                    })
                    ->badge()
                    ->color(fn(string $state): string => match(true) {
                        floatval($state) >= 50 => 'success',
                        floatval($state) >= 30 => 'warning',
                        default => 'gray',
                    })
                    ->alignCenter()
                    ->size('lg'),
            ])
            ->paginated(false)
            ->striped()
            ->defaultSort('votes_count', 'desc');
    }
}
