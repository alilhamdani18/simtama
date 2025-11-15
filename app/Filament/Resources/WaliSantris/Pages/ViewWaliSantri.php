<?php

namespace App\Filament\Resources\WaliSantris\Pages;

use App\Filament\Resources\WaliSantris\WaliSantriResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
class ViewWaliSantri extends ViewRecord
{
    protected static string $resource = WaliSantriResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->label('Edit Data'),
            DeleteAction::make()
                ->label('Hapus Data'),
            Action::make('back')
                ->label('Kembali')
                ->color('gray')
                ->url(fn() => WaliSantriResource::getUrl('index')),
        ];
    }

    // public static function infolist(infolist $infolist): Infolist
    // {
    //     return $infolist
    //         ->schema([
    //             // Section Foto Profil
    //             Section::make('Foto Profil')
    //                 ->description('Foto wali santri')
    //                 ->icon('heroicon-o-camera')
    //                 ->schema([
    //                     ImageEntry::make('image')
    //                         ->disk('public')
    //                         ->imageHeight(200)
    //                         ->imageWidth(200)
    //                         ->circular()
    //                         ->alignCenter()
    //                         ->extraImgAttributes([
    //                             'class' => 'border-4 border-primary-200 shadow-lg',
    //                         ]),
    //                 ])
    //                 ->columns(1)
    //                 ->collapsible(false),

    //             // Section Informasi Personal
    //             Section::make('Informasi Personal')
    //                 ->description('Data pribadi wali santri')
    //                 ->icon('heroicon-o-identification')
    //                 ->schema([
    //                     TextEntry::make('name')
    //                         ->label('Nama Lengkap')
    //                         ->icon('heroicon-o-user')
    //                         ->size('lg')
    //                         ->weight('font-semibold'),

    //                     TextEntry::make('relation')
    //                         ->label('Hubungan dengan Santri')
    //                         ->icon('heroicon-o-heart')
    //                         ->badge()
    //                         ->color(fn(string $state): string => match ($state) {
    //                             'Ayah' => 'success',
    //                             'Ibu' => 'pink',
    //                             'Kakek' => 'warning',
    //                             'Nenek' => 'purple',
    //                             default => 'gray',
    //                         })
    //                         ->formatStateUsing(fn($state) => strtoupper($state)),

    //                     TextEntry::make('contact')
    //                         ->label('Nomor Telepon/HP')
    //                         ->icon('heroicon-o-phone')
    //                         ->url(fn($state) => "tel:{$state}")
    //                         ->color('primary'),

    //                     TextEntry::make('address')
    //                         ->label('Alamat Lengkap')
    //                         ->icon('heroicon-o-map-pin')
    //                         ->columnSpanFull()
    //                         ->prose(),
    //                 ])
    //                 ->columns(2),

    //             // Section Informasi Santri
    //             Section::make('Informasi Santri')
    //                 ->description('Data santri yang diasuh')
    //                 ->icon('heroicon-o-academic-cap')
    //                 ->schema([
    //                     TextEntry::make('santri.name')
    //                         ->label('Nama Santri')
    //                         ->icon('heroicon-o-user-circle')
    //                         ->weight('font-medium'),

    //                     TextEntry::make('santri.nis')
    //                         ->label('NIS')
    //                         ->icon('heroicon-o-identification')
    //                         ->visible(fn($record) => !empty($record->santri?->nis)),

    //                     TextEntry::make('santri.kelas.name')
    //                         ->label('Kelas')
    //                         ->icon('heroicon-o-building-storefront')
    //                         ->visible(fn($record) => !empty($record->santri?->kelas)),
    //                 ])
    //                 ->columns(2)
    //                 ->visible(fn($record) => !empty($record->santri)),

    //             // Section Informasi Sistem
    //             Section::make('Informasi Sistem')
    //                 ->description('Data teknis sistem')
    //                 ->icon('heroicon-o-cog-6-tooth')
    //                 ->schema([
    //                     TextEntry::make('created_at')
    //                         ->label('Dibuat Pada')
    //                         ->icon('heroicon-o-calendar')
    //                         ->dateTime('l, d F Y H:i:s')
    //                         ->since()
    //                         ->color('gray'),

    //                     TextEntry::make('updated_at')
    //                         ->label('Terakhir Diupdate')
    //                         ->icon('heroicon-o-clock')
    //                         ->dateTime('l, d F Y H:i:s')
    //                         ->since()
    //                         ->color('gray'),

    //                     TextEntry::make('deleted_at')
    //                         ->label('Dihapus Pada')
    //                         ->icon('heroicon-o-trash')
    //                         ->dateTime('l, d F Y H:i:s')
    //                         ->since()
    //                         ->color('danger')
    //                         ->visible(fn($record) => !empty($record->deleted_at)),
    //                 ])
    //                 ->columns(2)
    //                 ->collapsible(),
    //         ]);
    // }
}




