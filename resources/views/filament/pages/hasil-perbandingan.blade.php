<x-filament-panels::page>
    <div
        class="overflow-x-auto rounded-xl border border-gray-200 dark:border-white/10 bg-white dark:bg-gray-900 shadow-sm">
        <table class="w-full text-left text-sm text-gray-600 dark:text-gray-300">
            <thead
                class="bg-gray-50 dark:bg-white/5 text-gray-900 dark:text-white font-bold border-b border-gray-200 dark:border-white/10">
                <tr>
                    <th class="px-6 py-4">Peringkat Akhir</th>
                    <th class="px-6 py-4">Nama Sepatu</th>
                    <th class="px-6 py-4">Nilai Gabungan (SAW + TOPSIS)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                @foreach ($hasilData as $row)
                    <tr class="hover:bg-gray-50 dark:hover:bg-white/5 transition">
                        <td class="px-6 py-4 font-bold text-lg {{ $loop->first ? 'text-primary-500' : '' }}">
                            {{ $row['rank_akhir'] }}
                            @if ($loop->first)
                                🏆
                            @endif
                        </td>
                        <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                            {{ $row['nama_sepatu'] }}
                        </td>
                        <td class="px-6 py-4">
                            {{ number_format($row['nilai_gabungan'], 5) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-filament-panels::page>
