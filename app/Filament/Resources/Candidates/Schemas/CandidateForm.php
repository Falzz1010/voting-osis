<?php

namespace App\Filament\Resources\Candidates\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CandidateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('election_id')
                    ->relationship('election', 'title')
                    ->required(),
                TextInput::make('nomor_urut')
                    ->required()
                    ->numeric(),
                TextInput::make('nama_ketua')
                    ->required(),
                TextInput::make('nama_wakil')
                    ->required(),
                TextInput::make('kelas_ketua')
                    ->required(),
                TextInput::make('kelas_wakil')
                    ->required(),
                TextInput::make('foto'),
                Textarea::make('visi')
                    ->columnSpanFull(),
                Textarea::make('misi')
                    ->columnSpanFull(),
                TextInput::make('video_url')
                    ->url(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
