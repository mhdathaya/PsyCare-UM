<?php

namespace App\Services;

use App\Models\Gejala;
use Illuminate\Support\Collection;

class Srq20Scoring
{
    /** Jumlah item standar SRQ-20. */
    public const ITEM_COUNT = 20;
    /**
     * Hitung skor SRQ-20: setiap jawaban "Ya" = 1 poin, "Tidak" = 0.
     *
     * @param  array<string, mixed>  $jawabanPerKode
     * @return array{total: int, detail: array<string, int>, ordered: list<array<string, mixed>>}
     */
    public function score(Collection $pertanyaanUrut, array $jawabanPerKode): array
    {
        $detail = [];
        $ordered = [];
        $total = 0;

        foreach ($pertanyaanUrut as $g) {
            $kode = (string) $g->kode;
            $raw = $jawabanPerKode[$kode] ?? 0;
            $nilai = ((int) $raw) >= 1 ? 1 : 0;
            $detail[$kode] = $nilai;
            $total += $nilai;
            $ordered[] = [
                'kode' => $kode,
                'kategori' => $g->kategori ? (string) $g->kategori : null,
                'teks' => (string) $g->nama,
                'nilai' => $nilai,
            ];
        }

        return ['total' => $total, 'detail' => $detail, 'ordered' => $ordered];
    }

    public function pertanyaanAktif(): Collection
    {
        return Gejala::forSkrining()->get();
    }

    /**
     * Kategori gangguan berdasarkan total skor (Ya=1, Tidak=0 per item).
     * &lt; 6 · 6–10 · 11–15 · &gt; 15 (16 ke atas untuk SRQ-20).
     */
    public static function kategoriGangguan(int $total): string
    {
        if ($total < 6) {
            return 'Tidak Ada Gangguan';
        }
        if ($total <= 10) {
            return 'Gangguan Ringan';
        }
        if ($total <= 15) {
            return 'Gangguan Sedang';
        }

        return 'Gangguan Berat';
    }

    /**
     * Kunci untuk filter materi coping (harus sama dengan nilai admin).
     */
    public static function kategoriSlug(string $kategoriLabel): string
    {
        return match ($kategoriLabel) {
            'Tidak Ada Gangguan' => 'tidak_ada',
            'Gangguan Ringan' => 'ringan',
            'Gangguan Sedang' => 'sedang',
            'Gangguan Berat' => 'berat',
            default => 'tidak_ada',
        };
    }

    /** Label untuk dropdown admin. */
    public static function kategoriTargetOptions(): array
    {
        return [
            'tidak_ada' => 'Tidak ada gangguan (skor di bawah 6)',
            'ringan' => 'Gangguan ringan (skor 6–10)',
            'sedang' => 'Gangguan sedang (skor 11–15)',
            'berat' => 'Gangguan berat (skor di atas 15)',
        ];
    }

    public static function kesimpulanSkor(int $total, int $jumlahPertanyaan): string
    {
        $kat = static::kategoriGangguan($total);
        $max = max(1, $jumlahPertanyaan);

        return "SRQ-20: total skor {$total} dari {$max} (jawaban Ya = 1, Tidak = 0 per item). "
            ."Kategori interpretasi: {$kat}. "
            .'Hasil skrining ini bukan diagnosis medis. '
            .'Jika skor tinggi atau Anda merasa tidak aman, hubungi tenaga kesehatan atau layanan krisis.';
    }
}
