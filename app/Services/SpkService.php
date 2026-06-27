<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\Penilaian;

class SpkService
{
    public function hitungTOPSIS()
    {
        $kriterias = Kriteria::all();
        $alternatifs = Alternatif::with('penilaians')->get();

        // 1. Mencari Nilai Pembagi (Euclidean Norm / Akar dari total kuadrat)
        $pembagi = [];
        foreach ($kriterias as $k) {
            $nilaiKriteria = Penilaian::query()->where('kriteria_id', $k->id)->pluck('nilai')->toArray();
            $sumKuadrat = array_reduce($nilaiKriteria, function ($carry, $item) {
                return $carry + pow($item, 2);
            }, 0);
            $pembagi[$k->id] = sqrt($sumKuadrat);
        }

        // 2. Matriks Keputusan Ternormalisasi Terbobot (Matriks Y)
        $matriksY = [];
        foreach ($alternatifs as $alt) {
            foreach ($kriterias as $k) {
                $penilaian = $alt->penilaians->where('kriteria_id', $k->id)->first();
                $nilaiAsli = $penilaian ? $penilaian->nilai : 0;

                $normalisasi = $pembagi[$k->id] != 0 ? $nilaiAsli / $pembagi[$k->id] : 0;
                $matriksY[$alt->id][$k->id] = $normalisasi * $k->bobot;
            }
        }

        // 3. Menentukan Solusi Ideal Positif (A+) & Ideal Negatif (A-)
        $idealPositif = [];
        $idealNegatif = [];

        foreach ($kriterias as $k) {
            $nilaiPerKriteria = array_column($matriksY, $k->id);
            if (empty($nilaiPerKriteria)) continue;

            if ($k->tipe == 'benefit') {
                $idealPositif[$k->id] = max($nilaiPerKriteria);
                $idealNegatif[$k->id] = min($nilaiPerKriteria);
            } else { // Sifat Cost (Harga)
                $idealPositif[$k->id] = min($nilaiPerKriteria);
                $idealNegatif[$k->id] = max($nilaiPerKriteria);
            }
        }

        // 4. Menghitung Jarak Solusi Ideal (D+ dan D-) & Nilai Preferensi (V)
        $hasilTOPSIS = [];
        foreach ($alternatifs as $alt) {
            $jarakPositif = 0;
            $jarakNegatif = 0;

            foreach ($kriterias as $k) {
                $y = $matriksY[$alt->id][$k->id] ?? 0;
                $jarakPositif += pow($y - ($idealPositif[$k->id] ?? 0), 2);
                $jarakNegatif += pow($y - ($idealNegatif[$k->id] ?? 0), 2);
            }

            $dPositif = sqrt($jarakPositif);
            $dNegatif = sqrt($jarakNegatif);
            
            // Rumus baku preferensi TOPSIS: D- / (D- + D+)
            $preferensi = ($dPositif + $dNegatif) != 0 ? $dNegatif / ($dPositif + $dNegatif) : 0;

            $hasilTOPSIS[] = [
                'alternatif_id' => $alt->id,
                'nama_sepatu' => $alt->nama_sepatu,
                'skor_topsis' => $preferensi,       // Target utama HasilChartWidget baru
                'topsis_nilai' => $preferensi,      // Alias cadangan
                'nilai_gabungan' => $preferensi,    // Alias pengaman anti-error tabel lama
            ];
        }

        // 5. Mengurutkan dari nilai preferensi terbesar ke terkecil
        usort($hasilTOPSIS, function ($a, $b) {
            return $b['skor_topsis'] <=> $a['skor_topsis'];
        });

        // 6. Memberikan peringkat (Ranking)
        foreach ($hasilTOPSIS as $index => $hasil) {
            $rank = $index + 1;
            $hasilTOPSIS[$index]['rank'] = $rank;
            $hasilTOPSIS[$index]['rank_akhir'] = $rank;
        }

        return collect($hasilTOPSIS);
    }

    public function getPerbandingan()
    {
        $topsis = $this->hitungTOPSIS();

        $perbandingan = [];
        foreach ($topsis as $data) {
            $perbandingan[] = [
                'nama_sepatu' => $data['nama_sepatu'],
                'topsis_rank' => $data['rank'],          // Peringkat murni TOPSIS
                'topsis_nilai' => $data['skor_topsis'],  // Skor murni TOPSIS
                'nilai_gabungan' => $data['skor_topsis'] // Pengaman anti-error
            ];
        }

        return collect($perbandingan);
    }
}