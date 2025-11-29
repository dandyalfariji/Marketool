<?php

namespace App\Filament\Resources\Heroes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class HeroForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            // HANYA INPUT GAMBAR
            FileUpload::make('image_url')
                ->label('Gambar Hero')
                ->image()
                ->disk('public')
                ->directory('hero-images')
                ->required(),

            // Semua input teks (title, subtitle, dll) kita hapus dari sini
        ]);
    }
}