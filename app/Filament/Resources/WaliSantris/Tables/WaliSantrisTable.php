<?php

namespace App\Filament\Resources\WaliSantris\Tables;

use App\Filament\Resources\WaliSantris\WaliSantriResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WaliSantrisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('name')
                    ->label('Nama Wali Santri')
                    ->searchable(),
                TextColumn::make('santri.name')
                    ->searchable(),
                TextColumn::make('relation')
                    ->label('Hubungan')
                    ->icon(fn($state) => match ($state) {
                        'Ayah' => Heroicon::UserGroup,
                        'Ibu' => Heroicon::UserCircle,
                        default => Heroicon::User,
                    })
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Ayah' => 'success',
                        'Ibu' => 'warning',
                        default => 'secondary',
                    })
                    ->searchable(),
                TextColumn::make('contact')
                    ->searchable(),
                TextColumn::make('address')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: false),

            ])
            ->filters([
                //
            ])
            // ->recordUrl(function ($record) {
            //     return WaliSantriResource::getUrl('view', ['record' => $record]);
            // })
            ->recordActions([

                ViewAction::make()
                    ->modalHeading(fn($record) => "Detail: {$record->name}")
                    ->infolist([
                        Section::make('Informasi Personal')
                            ->schema([
                                ImageEntry::make('image')
                                    ->label('Profile')
                                    ->disk('public')
                                    ->imageHeight(150)
                                    ->imageWidth(150)
                                    ->alignCenter(),

                                Grid::make(1)
                                    ->schema([
                                        TextEntry::make('name')
                                            ->label('Nama Lengkap')
                                            ->icon('heroicon-o-user'),

                                        TextEntry::make('relation')
                                            ->label('Hubungan')
                                            ->badge()
                                            ->color(fn($state) => match ($state) {
                                                'Ayah' => 'success',
                                                'Ibu' => 'pink',
                                                default => 'gray',
                                            }),

                                        TextEntry::make('contact')
                                            ->label('Kontak')
                                            ->icon('heroicon-o-phone'),

                                        TextEntry::make('address')
                                            ->label('Alamat')
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(1)
                                    ->columnSpan(1)
                            ])
                            ->columns(2),

                        Section::make('Informasi Santri')
                            ->schema([
                                TextEntry::make('santri.name')
                                    ->label('Nama Santri'),

                                TextEntry::make('santri.class')
                                    ->label('Kelas'),
                            ])
                            ->columns(2)
                            ->visible(fn($record) => !empty($record->santri)),
                    ])
                    ->modalWidth('4xl')
                    ->modalSubmitAction(false) // Sembunyikan tombol submit
                    ->modalCancelActionLabel('Tutup'),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
