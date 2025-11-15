<?php

namespace App\Filament\Resources\LaporanTamus\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Image;
use Filament\Schemas\Schema;

class LaporanTamuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date')
                    ->required(),
                Select::make('santri_id')
                    ->relationship('santri', 'name')
                    ->required(),
                Select::make('wali_santri_id')
                    ->relationship('wali_santri', 'name')
                    ->required(),
                TextInput::make('note')
                    ->required(),
                FileUpload::make('image')
                    ->directory('santri-images')
                    ->visibility('public')
                    ->disk('public')
                    ->image()
                    ->preserveFilenames()
                    ->nullable(),
            ]);
    }
}
