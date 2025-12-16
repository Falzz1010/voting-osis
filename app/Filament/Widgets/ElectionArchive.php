<?php

namespace App\Filament\Widgets;

use App\Models\Election;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class ElectionArchive extends BaseWidget
{
    protected static ?int $sort = 5;
    protected int | string | array $columnSpan = 'full';
    
    protected static ?string $heading = '📁 Arsip Pemilihan';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Election::query()
                    ->where('status', '!=', 'active')
                    ->orWhere('end_date', '<', now())
                    ->orderBy('created_at', 'desc')
            )
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Pemilihan')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn(Election $record) => $record->description),
                
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Tanggal Mulai')
                    ->date('d M Y')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('end_date')
                    ->label('Tanggal Selesai')
                    ->date('d M Y')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('votes_count')
                    ->label('Total Suara')
                    ->counts('votes')
                    ->badge()
                    ->color('success'),
                
                Tables\Columns\TextColumn::make('candidates_count')
                    ->label('Kandidat')
                    ->counts('candidates')
                    ->badge()
                    ->color('info'),
                
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'active' => 'success',
                        'completed' => 'info',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                
                Tables\Columns\IconColumn::make('is_locked')
                    ->label('Terkunci')
                    ->boolean()
                    ->trueIcon('heroicon-o-lock-closed')
                    ->falseIcon('heroicon-o-lock-open')
                    ->trueColor('danger')
                    ->falseColor('success'),
                
                Tables\Columns\TextColumn::make('download')
                    ->label('Aksi')
                    ->formatStateUsing(fn () => 'Download PDF')
                    ->url(fn (Election $record): string => route('export.election.pdf', $record->id))
                    ->openUrlInNewTab()
                    ->color('primary')
                    ->icon('heroicon-o-document-arrow-down'),
            ])
            ->emptyStateHeading('Tidak ada arsip pemilihan')
            ->emptyStateDescription('Arsip pemilihan yang sudah selesai akan muncul di sini')
            ->emptyStateIcon('heroicon-o-archive-box')
            ->paginated([10, 25, 50]);
    }
}
