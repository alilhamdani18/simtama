<?php

namespace App\Filament\Resources\LaporanTamus\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LaporanTamusTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date')
                    ->searchable(),
                TextColumn::make('santri.name')
                    ->label('Nama Santri')
                    ->searchable(),
                TextColumn::make('wali_santri.relation')
                    ->label('Yang Berkunjung')
                    ->badge()
                    ->color(fn($state) => match ($state) {
                        'Ayah' => 'success',
                        'Ibu' => 'pink',
                        default => 'gray',
                    })
                    ->searchable(),
                TextColumn::make('wali_santri.contact')
                    ->label('Kontak Wali Santri')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('note')
                    ->label('Keperluan')
                    ->searchable(),
                ImageColumn::make('image')
                    ->imageHeight(100)
                    ->label('Dokumentasi')
                    ->disk('public')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()
                    ->modalHeading(fn($record) => "Detail: {$record->name}")
                    ->infolist([
                        Section::make('Informasi Personal')
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        Grid::make(1)
                                            ->schema([

                                                ImageEntry::make('image')
                                                    ->label('Dokumentasi')
                                                    ->disk('public')
                                                    ->imageWidth(400)
                                                    ->imageHeight(300)
                                                    ->alignCenter(),
                                            ])
                                            ->columnSpan(2),

                                        // Kolom Kanan: Semua Text Entry lainnya
                                        Grid::make(1)
                                            ->schema([
                                                TextEntry::make('date')
                                                    ->label('Tanggal Kunjungan')
                                                    ->icon(Heroicon::CalendarDays),
                                                TextEntry::make('wali_santri.relation')
                                                    ->label('Yang Berkunjung')
                                                    ->badge()
                                                    ->color(fn($state) => match ($state) {
                                                        'Ayah' => 'success',
                                                        'Ibu' => 'pink',
                                                        default => 'gray',
                                                    }),
                                                TextEntry::make('wali_santri.name')
                                                    ->label('Nama Wali santri'),
                                                TextEntry::make('wali_santri.contact')
                                                    ->label('Kontak Wali santri')
                                                    ->columnSpanFull(),

                                                TextEntry::make('santri.name')
                                                    ->label('Nama Santri')
                                                    ->icon('heroicon-o-user-group'),
                                                TextEntry::make('note')
                                                    ->label('Keperluan Kunjungan')

                                            ])
                                            ->columns(1)
                                            ->columnSpan(1), // Pastikan Container menempati 1 kolom di Grid induk

                                    ]),
                            ]),
                    ])
                    ->modalWidth('4xl')
                    ->modalSubmitAction(false)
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
