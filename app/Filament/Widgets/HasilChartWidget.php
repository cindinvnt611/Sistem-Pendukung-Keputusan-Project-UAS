<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Services\SpkService;

class HasilChartWidget extends ChartWidget
{
    // 1. REVISI JUDUL: Hapus tulisan (SAW + TOPSIS)
    protected static ?string $heading = 'Grafik Perankingan Sepatu Lokal (Metode TOPSIS)';
    
    protected static ?int $sort = 3; 

    protected function getData(): array
    {
        $spkService = new SpkService();
        
        // Kita ambil data yang sudah diurutkan dari skor terbesar ke terkecil
        $data = collect($spkService->getPerbandingan());

        $top5 = $data->take(5);

        return [
            'datasets' => [
                [
                    'label' => 'Nilai Preferensi (V)', // Nama ilmiah skor TOPSIS
                    // 2. REVISI TARGET PLUCK: Ganti dari nilai_gabungan ke skor_topsis
                    'data' => $top5->pluck('skor_topsis')->map(fn($val) => round($val, 4))->toArray(),
                    'backgroundColor' => '#10b981', 
                    'borderRadius' => 4, 
                ],
            ],
            'labels' => $top5->pluck('nama_sepatu')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}