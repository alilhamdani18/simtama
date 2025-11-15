<?php

namespace App\Filament\Resources\Santris\Tables;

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
use Filament\Tables\Table;
use Illuminate\Container\Container;
use Illuminate\Contracts\Container\Container as ContractsContainer;

class SantrisTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Profil')
                    ->disk('public')
                    ->circular(),
                TextColumn::make('name')
                    ->label('Nama Santri')
                    ->searchable(),
                TextColumn::make('birth')
                    ->label('Tanggal Lahir')
                    ->searchable(),
                TextColumn::make('gender')
                    ->label('Jenis Kelamin')
                    ->icon(fn($state) => match ($state) {
                        'Laki-Laki' => Heroicon::UserCircle,
                        'Perempuan' => Heroicon::UserCircle,
                        default => Heroicon::User,
                    })
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Laki-Laki' => 'success',
                        'Perempuan' => 'danger',
                        default => 'secondary',
                    })
                    ->searchable(),
                TextColumn::make('class')
                    ->searchable(),
                TextColumn::make('address')
                    ->label('Alamat')
                    ->searchable()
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
                                Grid::make(2)
                                    ->schema([
                                        ImageEntry::make('image')
                                            ->disk('public')
                                            ->imageHeight(200)
                                            ->imageWidth(200)
                                            ->alignCenter(),

                                        // Kolom Kanan: Semua Text Entry lainnya
                                        Grid::make(1) 
                                            ->schema([
                                                TextEntry::make('name')
                                                    ->label('Nama Lengkap')
                                                    ->icon('heroicon-o-user'),

                                                TextEntry::make('gender')
                                                    ->label('Jenis Kelamin')
                                                    ->badge()
                                                    ->color(fn($state) => match ($state) {
                                                        'Laki-Laki' => 'success',
                                                        'Perempuan' => 'pink',
                                                        default => 'gray',
                                                    }),

                                                TextEntry::make('class')
                                                    ->label('kelas')
                                                    ->icon('heroicon-o-user-group'),
                                                TextEntry::make('address')
                                                    ->label('Alamat')
                                                    ->columnSpanFull(),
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
