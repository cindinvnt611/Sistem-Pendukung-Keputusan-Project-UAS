<?php

namespace App\Filament\Resources\PenilaianResource\Pages;

use App\Filament\Resources\PenilaianResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreatePenilaian extends CreateRecord
{
    protected static string $resource = PenilaianResource::class;

    // Kita CEGAT fungsi penyimpanan default Filament:
    protected function handleRecordCreation(array $data): Model
    {
        $alternatifId = $data['alternatif_id'];
        $inputNilai = $data['input_nilai']; // Isi array angkanya

        $lastRecord = null;

        // Kita looping dan simpan 5 kali ke database secara massal di belakang layar!
        foreach ($inputNilai as $kriteriaId => $angkaNilai) {
            $lastRecord = \App\Models\Penilaian::updateOrCreate(
                [
                    'alternatif_id' => $alternatifId,
                    'kriteria_id' => $kriteriaId,
                ],
                [
                    'nilai' => $angkaNilai,
                ]
            );
        }

        return $lastRecord; // Balikin 1 record biar Filament seneng & nggak error
    }

    // Biar sehabis simpan langsung dilempar balik ke halaman tabel utama:
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}