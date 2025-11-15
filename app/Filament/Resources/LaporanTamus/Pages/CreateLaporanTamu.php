<?php

namespace App\Filament\Resources\LaporanTamus\Pages;

use App\Filament\Resources\LaporanTamus\LaporanTamuResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLaporanTamu extends CreateRecord
{
    protected static string $resource = LaporanTamuResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
