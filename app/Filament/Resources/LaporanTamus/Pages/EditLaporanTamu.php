<?php

namespace App\Filament\Resources\LaporanTamus\Pages;

use App\Filament\Resources\LaporanTamus\LaporanTamuResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLaporanTamu extends EditRecord
{
    protected static string $resource = LaporanTamuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
