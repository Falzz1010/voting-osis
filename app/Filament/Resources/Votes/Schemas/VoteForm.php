<?php

namespace App\Filament\Resources\Votes\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VoteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('election_id')
                    ->relationship('election', 'title')
                    ->required(),
                Select::make('candidate_id')
                    ->relationship('candidate', 'id')
                    ->required(),
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                TextInput::make('ip_address'),
                TextInput::make('user_agent'),
            ]);
    }
}
