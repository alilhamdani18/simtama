<?php

namespace App\Filament\Resources\WaliSantris\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WaliSantriForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->directory('santri-images')
                    ->visibility('public')
                    ->disk('public')
                    ->image(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('relation')
                    ->required(),
                TextInput::make('contact')
                    ->required(),
                TextInput::make('address')
                    ->required(),

                Select::make('santri_id')
                    ->relationship('santri', 'name')
                    ->required(),

            ]);
    }
}
