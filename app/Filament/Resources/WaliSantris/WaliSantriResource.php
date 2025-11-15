<?php

namespace App\Filament\Resources\WaliSantris;

use App\Filament\Resources\WaliSantris\Pages\CreateWaliSantri;
use App\Filament\Resources\WaliSantris\Pages\EditWaliSantri;
use App\Filament\Resources\WaliSantris\Pages\ListWaliSantris;
use App\Filament\Resources\WaliSantris\Pages\ViewWaliSantri;
use App\Filament\Resources\WaliSantris\Schemas\WaliSantriForm;
use App\Filament\Resources\WaliSantris\Tables\WaliSantrisTable;
use App\Models\WaliSantri;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class WaliSantriResource extends Resource
{
    protected static ?string $model = WaliSantri::class;

    protected static ?int $navigationSort = 30;


    protected static string|BackedEnum|null $navigationIcon = Heroicon::Users;

    protected static ?string $recordTitleAttribute = 'Wali Santri';

    protected static ?string $navigationLabel = 'Wali Santri';

    protected static ?string $pluralLabel = 'Wali Santri';

    protected static ?string $slug = 'wali-santri';

    public static function form(Schema $schema): Schema
    {
        return WaliSantriForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WaliSantrisTable::configure($table);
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
            'index' => ListWaliSantris::route('/'),
            'create' => CreateWaliSantri::route('/create'),
            'edit' => EditWaliSantri::route('/{record}/edit'),
            // 'view' => ViewWaliSantri::route('/{record}/view'),
        ];
    }

    // public static function getNavigationGroup() : ?string
    // {
    //     return 'Master Data';
    // }
}
