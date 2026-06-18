<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\Alternatif;
use App\Models\Penilaian;

class SpkService
{
    public function hitungSAW()
    {
        $kriterias = Kriteria::all();
        $alternatifs = Alternatif::with('penilaians')->get();

        $minMax = [];
        foreach ($kriterias as $k) {
            $nilaiKriteria = Penilaian::query()->where('kriteria_id', $k->id)->pluck('nilai')->toArray();
            if (empty($nilaiKriteria)) continue;
            
            $minMax[$k->id] = [
                'max' => max($nilaiKriteria),
                'min' => min($nilaiKriteria),
            ];
        }

        $hasilSAW = [];
        foreach ($alternatifs as $alt) {
            $totalNilai = 0;
            foreach ($kriterias as $k) {
                $penilaian = $alt->penilaians->where('kriteria_id', $k->id)->first();
                $nilaiAsli = $penilaian ? $penilaian->nilai : 0;

                if ($k->tipe == 'benefit') {
                    $normalisasi = $minMax[$k->id]['max'] != 0 ? $nilaiAsli / $minMax[$k->id]['max'] : 0;
                } else { 
                    $normalisasi = $nilaiAsli != 0 ? $minMax[$k->id]['min'] / $nilaiAsli : 0;
                }
                $totalNilai += $normalisasi * $k->bobot;
            }

            $hasilSAW[] = [
                'alternatif_id' => $alt->id,
                'nama_sepatu' => $alt->nama_sepatu,
                'nilai_saw' => $totalNilai
            ];
        }

        usort($hasilSAW, function ($a, $b) {
            return $b['nilai_saw'] <=> $a['nilai_saw'];
        });

        foreach ($hasilSAW as $index => $hasil) {
            $hasilSAW[$index]['rank'] = $index + 1;
        }

        return collect($hasilSAW);
    }

    public function hitungTOPSIS()
    {
        $kriterias = Kriteria::all();
        $alternatifs = Alternatif::with('penilaians')->get();

        $pembagi = [];
        foreach ($kriterias as $k) {
            $nilaiKriteria = Penilaian::query()->where('kriteria_id', $k->id)->pluck('nilai')->toArray();
            $sumKuadrat = array_reduce($nilaiKriteria, function ($carry, $item) {
                return $carry + pow($item, 2);
            }, 0);
            $pembagi[$k->id] = sqrt($sumKuadrat);
        }

        $matriksY = [];
        foreach ($alternatifs as $alt) {
            foreach ($kriterias as $k) {
                $penilaian = $alt->penilaians->where('kriteria_id', $k->id)->first();
                $nilaiAsli = $penilaian ? $penilaian->nilai : 0;

                $normalisasi = $pembagi[$k->id] != 0 ? $nilaiAsli / $pembagi[$k->id] : 0;
                $matriksY[$alt->id][$k->id] = $normalisasi * $k->bobot;
            }
        }

        $idealPositif = [];
        $idealNegatif = [];

        foreach ($kriterias as $k) {
            $nilaiPerKriteria = array_column($matriksY, $k->id);
            if (empty($nilaiPerKriteria)) continue;

            if ($k->tipe == 'benefit') {
                $idealPositif[$k->id] = max($nilaiPerKriteria);
                $idealNegatif[$k->id] = min($nilaiPerKriteria);
            } else { 
                $idealPositif[$k->id] = min($nilaiPerKriteria);
                $idealNegatif[$k->id] = max($nilaiPerKriteria);
            }
        }

        $hasilTOPSIS = [];
        foreach ($alternatifs as $alt) {
            $jarakPositif = 0;
            $jarakNegatif = 0;

            foreach ($kriterias as $k) {
                $y = $matriksY[$alt->id][$k->id] ?? 0;
                $jarakPositif += pow($y - $idealPositif[$k->id], 2);
                $jarakNegatif += pow($y - $idealNegatif[$k->id], 2);
            }

            $dPositif = sqrt($jarakPositif);
            $dNegatif = sqrt($jarakNegatif);
            $preferensi = ($dPositif + $dNegatif) != 0 ? $dNegatif / ($dPositif + $dNegatif) : 0;

            $hasilTOPSIS[] = [
                'alternatif_id' => $alt->id,
                'nama_sepatu' => $alt->nama_sepatu,
                'nilai_topsis' => $preferensi
            ];
        }

        usort($hasilTOPSIS, function ($a, $b) {
            return $b['nilai_topsis'] <=> $a['nilai_topsis'];
        });

        foreach ($hasilTOPSIS as $index => $hasil) {
            $hasilTOPSIS[$index]['rank'] = $index + 1;
        }

        return collect($hasilTOPSIS);
    }

    public function getPerbandingan()
    {
        $saw = $this->hitungSAW()->keyBy('alternatif_id');
        $topsis = $this->hitungTOPSIS()->keyBy('alternatif_id');

        $perbandingan = [];
        foreach ($saw as $id => $dataSaw) {
            $sawNilai = $dataSaw['nilai_saw'];
            $topsisNilai = $topsis[$id]['nilai_topsis'] ?? 0;
            
            // MENGGABUNGKAN NILAI: Rata-rata dari skor SAW dan TOPSIS
            $nilaiGabungan = ($sawNilai + $topsisNilai) / 2;

            $perbandingan[] = [
                'nama_sepatu' => $dataSaw['nama_sepatu'],
                'saw_rank' => $dataSaw['rank'],
                'saw_nilai' => $sawNilai,
                'topsis_rank' => $topsis[$id]['rank'] ?? '-',
                'topsis_nilai' => $topsisNilai,
                'nilai_gabungan' => $nilaiGabungan,
            ];
        }

        // URUTKAN BERDASARKAN NILAI GABUNGAN (Tertinggi ke Terendah)
        usort($perbandingan, function ($a, $b) {
            return $b['nilai_gabungan'] <=> $a['nilai_gabungan'];
        });

        // BUAT RANKING AKHIR YANG SUDAH MENYATU
        foreach ($perbandingan as $index => $data) {
            $perbandingan[$index]['rank_akhir'] = $index + 1;
        }

        return collect($perbandingan);
    }
}