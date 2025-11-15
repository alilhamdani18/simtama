<?php

namespace App\Filament\Resources\WaliSantris\Pages;

use App\Filament\Resources\WaliSantris\WaliSantriResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListWaliSantris extends ListRecords
{
    protected static string $resource = WaliSantriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Data')
                ->icon(Heroicon::PlusCircle)
                ->successRedirectUrl(fn() => $this->getResource()::getUrl('index')),
        ];
    }
}
