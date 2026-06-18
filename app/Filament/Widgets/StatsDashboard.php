<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Services\SpkService; // Pastikan ini dipanggil

class StatsDashboard extends BaseWidget
{
    // Mengatur urutan agar tampil di atas (sebelum grafik)
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        // Tarik data SPK untuk mencari Rank 1
        $spkService = new SpkService();
        $data = collect($spkService->getPerbandingan());
        $top = $data->first();

        // Buat logic untuk kartu Rank 1
        $topStat = Stat::make('🏆 Rekomendasi (Rank 1)', 'Belum ada data')
            ->description('Silakan isi penilaian')
            ->color('danger')
            ->icon('heroicon-o-x-circle');

        if ($top) {
            $topStat = Stat::make('🏆 Rekomendasi (Rank 1)', $top['nama_sepatu'])
                ->description('Skor: ' . number_format($top['nilai_gabungan'], 5))
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success')
                ->chart([7, 2, 10, 3, 15, 4, 17]);
        }

        // Tampilkan 3 kartu sekaligus dalam 1 baris
        return [
            Stat::make('Total Sepatu', Alternatif::count())
                ->description('Jumlah alternatif yang dinilai')
                ->icon('heroicon-o-shopping-bag'),
            Stat::make('Total Kriteria', Kriteria::count())
                ->description('Parameter penilaian aktif')
                ->icon('heroicon-o-clipboard-document-list'),
            $topStat, // Kartu Rank 1 langsung masuk ke sini
        ];
    }
}