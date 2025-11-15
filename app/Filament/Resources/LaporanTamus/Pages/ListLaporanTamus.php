<?php

namespace App\Filament\Resources\LaporanTamus\Pages;

use App\Filament\Resources\LaporanTamus\LaporanTamuResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListLaporanTamus extends ListRecords
{
    protected static string $resource = LaporanTamuResource::class;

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
