<?php

namespace App\Filament\Widgets;

use App\Models\LaporanTamu;
use App\Models\Santri;
use App\Models\WaliSantri;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static bool $isLazy = false;
    protected ?string $heading = 'Analytics';

    protected ?string $description = 'An overview of some analytics.';
    protected function getStats(): array
    {
        $totalSantri = Santri::count();
        $totalWaliSantri = WaliSantri::count();
        $totalKunjungan = LaporanTamu::count();
        return [
            Stat::make('Total Santri', $totalSantri)
                ->description('Total Santri Asrama')
                ->descriptionIcon('heroicon-o-user-group')
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('success'),
            Stat::make('Total Wali Santri', $totalWaliSantri)
                ->description('Total Wali Santri Asrama')
                ->descriptionIcon('heroicon-o-user-circle')
                ->chart([2, 3, 6, 7, 5, 4, 10, 4, 3, 2])
                ->color('warning'),
            Stat::make('Jumlah Kunjungan', $totalKunjungan)
                ->description('Total Kunjungan Tamu')
                ->descriptionIcon('heroicon-o-user-group')
                ->chart([3, 10, 5, 8, 4, 8, 12, 4, 6])
                ->color('danger'),
        ];
    }
}
