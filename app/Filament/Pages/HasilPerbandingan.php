<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Services\SpkService;

class HasilPerbandingan extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Hasil Perhitungan';
    protected static ?string $title = 'Perbandingan Hasil SAW dan TOPSIS';
    protected static ?string $navigationGroup = 'Laporan';

    protected static string $view = 'filament.pages.hasil-perbandingan';

    public $hasilData = [];

    // Fungsi mount() akan berjalan otomatis saat halaman dibuka
    public function mount(SpkService $spkService)
    {
        $this->hasilData = $spkService->getPerbandingan()->toArray();
    }
}