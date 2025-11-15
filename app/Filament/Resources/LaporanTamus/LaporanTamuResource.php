<?php

namespace App\Filament\Resources\LaporanTamus;

use App\Filament\Resources\LaporanTamus\Pages\CreateLaporanTamu;
use App\Filament\Resources\LaporanTamus\Pages\EditLaporanTamu;
use App\Filament\Resources\LaporanTamus\Pages\ListLaporanTamus;
use App\Filament\Resources\LaporanTamus\Schemas\LaporanTamuForm;
use App\Filament\Resources\LaporanTamus\Tables\LaporanTamusTable;
use App\Models\LaporanTamu;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LaporanTamuResource extends Resource
{
    protected static ?string $model = LaporanTamu::class;

    protected static ?int $navigationSort = 50;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentText;

    protected static ?string $recordTitleAttribute = 'Laporan Tamu';

    protected static ?string $navigationLabel = 'Laporan Tamu';

    protected static ?string $pluralLabel = 'Laporan Tamu';

    protected static ?string $slug = 'laporan-tamu';

    public static function form(Schema $schema): Schema
    {
        return LaporanTamuForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LaporanTamusTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLaporanTamus::route('/'),
            'create' => CreateLaporanTamu::route('/create'),
            'edit' => EditLaporanTamu::route('/{record}/edit'),
        ];
    }
}
