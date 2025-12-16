<?php

namespace App\Filament\Resources\Candidates\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CandidatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('election.title')
                    ->searchable(),
                TextColumn::make('nomor_urut')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('nama_ketua')
                    ->searchable(),
                TextColumn::make('nama_wakil')
                    ->searchable(),
                TextColumn::make('kelas_ketua')
                    ->searchable(),
                TextColumn::make('kelas_wakil')
                    ->searchable(),
                TextColumn::make('foto')
                    ->searchable(),
                TextColumn::make('video_url')
                    ->searchable(),
                IconColumn::make('is_active')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
