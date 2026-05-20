<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HasilDiagnosa;
use App\Services\Srq20Scoring;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('dari');
        $to = $request->input('sampai');

        $q = HasilDiagnosa::query()->with('mahasiswa')->orderByDesc('created_at');
        if ($from) {
            $q->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $q->whereDate('created_at', '<=', $to);
        }

        $countQuery = HasilDiagnosa::query();
        if ($from) {
            $countQuery->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $countQuery->whereDate('created_at', '<=', $to);
        }
        $total = $countQuery->count();

        $items = $q->paginate(30)->withQueryString();

        return view('admin.laporan.index', compact('items', 'from', 'to', 'total'));
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $from = $request->input('dari');
        $to = $request->input('sampai');

        $filename = 'laporan-skrining-'.now()->format('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($from, $to) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'Tanggal', 'Nama', 'NIM', 'Fakultas', 'Prodi', 'Angkatan', 'Jenis kelamin', 'Umur', 'SRQ total', 'Kategori gangguan', 'Positif (≥6)']);

            $q = HasilDiagnosa::query()->with('mahasiswa')->orderByDesc('created_at');
            if ($from) {
                $q->whereDate('created_at', '>=', $from);
            }
            if ($to) {
                $q->whereDate('created_at', '<=', $to);
            }

            $q->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $r) {
                    $kat = $r->srq_total !== null ? Srq20Scoring::kategoriGangguan((int) $r->srq_total) : '';
                    $jk = match ($r->jenis_kelamin) {
                        'perempuan' => 'Perempuan',
                        'laki-laki' => 'Laki-laki',
                        default => '',
                    };
                    fputcsv($out, [
                        $r->id,
                        $r->created_at?->format('Y-m-d H:i'),
                        $r->nama,
                        $r->nim ?? $r->mahasiswa?->nim,
                        $r->fakultas,
                        $r->prodi,
                        $r->angkatan,
                        $jk,
                        $r->umur,
                        $r->srq_total ?? '',
                        $kat,
                        $r->srq_positif === null ? '' : ($r->srq_positif ? 'Ya' : 'Tidak'),
                    ]);
                }
            });
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
