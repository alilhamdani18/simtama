<?php

namespace App\Filament\Resources\Santris\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SantriForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('name')
                    ->required(),
                DatePicker::make('birth')
                    ->required(),
                Select::make('gender')
                    ->options(['Laki-Laki' => 'Laki  laki', 'Perempuan' => 'Perempuan'])
                    ->required(),
                TextInput::make('class')
                    ->required(),
                // Select::make('parent_id')
                //     ->relationship('wali_santri', 'name')
                //     ->required(),
                Textarea::make('address')
                    ->required(),
                FileUpload::make('image')
                    ->directory('santri-images')
                    ->visibility('public')
                    ->disk('public')
                    ->image()
                    ->preserveFilenames()
                    ->nullable(),

                // TextInput::make('parent_name')
                //     ->required(),
                // TextInput::make('parent_contact')
                //     ->required(),
            ]);
    }
}
