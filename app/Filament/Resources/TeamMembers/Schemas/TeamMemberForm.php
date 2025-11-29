<?php

namespace App\Filament\Resources\TeamMembers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TeamMemberForm
{
    /**
     * Configure the schema.
     */
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            TextInput::make('name')
                ->label('Nama Lengkap')
                ->required()
                ->maxLength(255),
            
            TextInput::make('role')
                ->label('Jabatan (Role)')
                ->required()
                ->maxLength(255),

            // INI ADALAH INPUT FILE-NYA
            FileUpload::make('photo_url')
                ->label('Foto Anggota Tim')
                ->image()
                ->disk('public')
                ->directory('team-photos')
                ->required(),
        ]);
    }
}