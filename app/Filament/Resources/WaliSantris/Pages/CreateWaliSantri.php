<?php

namespace App\Filament\Resources\WaliSantris\Pages;

use App\Filament\Resources\WaliSantris\WaliSantriResource;
use Filament\Resources\Pages\CreateRecord;

class CreateWaliSantri extends CreateRecord
{
    protected static string $resource = WaliSantriResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
