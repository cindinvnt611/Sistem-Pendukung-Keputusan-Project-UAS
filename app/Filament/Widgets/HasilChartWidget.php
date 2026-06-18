<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Services\SpkService;

class HasilChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Grafik Skor Sepatu (SAW + TOPSIS)';
    
    // Angka sort ini buat ngatur posisi widget (makin besar makin di bawah)
    protected static ?int $sort = 3; 

    protected function getData(): array
    {
        $spkService = new SpkService();
        $data = collect($spkService->getPerbandingan());

        // Kita ambil 5 besar aja biar grafiknya proporsional dan nggak kepenuhan
        $top5 = $data->take(5);

        return [
            'datasets' => [
                [
                    'label' => 'Nilai Gabungan',
                    'data' => $top5->pluck('nilai_gabungan')->map(fn($val) => round($val, 4))->toArray(),
                    'backgroundColor' => '#10b981', // Warna hijau kalem (emerald)
                    'borderRadius' => 4, // Biar ujung batangnya agak melengkung estetik
                ],
            ],
            'labels' => $top5->pluck('nama_sepatu')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar'; // Jenis grafiknya: Batang
    }
}