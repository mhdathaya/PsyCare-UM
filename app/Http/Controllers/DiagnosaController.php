<?php

namespace App\Http\Controllers;

use App\Models\CopingStrategy;
use App\Models\HasilDiagnosa;
use App\Services\Srq20Scoring;
use Illuminate\Http\Request;

class DiagnosaController extends Controller
{
    public function __construct(
        private readonly Srq20Scoring $srq20
    ) {}

    /**
     * SRQ-20: tepat 20 item aktif; Ya=1, Tidak=0; kategori total: &lt;6, 6–10, 11–15, &gt;15.
     */
    public function processSrq(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'umur' => 'required|integer|min:1|max:120',
            'nim' => 'required|string|max:32',
            'fakultas' => 'required|string|max:160',
            'prodi' => 'required|string|max:160',
            'angkatan' => 'required|string|max:16',
            'jenis_kelamin' => 'required|in:laki-laki,perempuan',
        ]);

        $jawaban = $request->input('gejala');
        if (! is_array($jawaban)) {
            return redirect()->back()->withInput()->withErrors(['gejala' => 'Data jawaban tidak valid.']);
        }

        $pertanyaan = $this->srq20->pertanyaanAktif();
        if ($pertanyaan->isEmpty()) {
            return redirect()->back()->withErrors(['gejala' => 'Belum ada pertanyaan SRQ yang aktif.']);
        }

        if ($pertanyaan->count() !== Srq20Scoring::ITEM_COUNT) {
            return redirect()->back()->withErrors([
                'gejala' => 'SRQ-20 memerlukan tepat '.Srq20Scoring::ITEM_COUNT.' pertanyaan aktif. Saat ini: '.$pertanyaan->count().' item. Lengkapi data pertanyaan di admin.',
            ]);
        }

        if (count($jawaban) !== Srq20Scoring::ITEM_COUNT) {
            return redirect()->back()->withInput()->withErrors([
                'gejala' => 'Jumlah jawaban harus '.Srq20Scoring::ITEM_COUNT.' (SRQ-20).',
            ]);
        }

        foreach ($pertanyaan as $g) {
            if (! array_key_exists($g->kode, $jawaban)) {
                return redirect()->back()->withInput()->withErrors(['gejala' => 'Jawaban tidak lengkap untuk kode '.$g->kode.'.']);
            }
        }

        $nama = $validated['nama'];
        $umur = (int) $validated['umur'];
        $nim = $validated['nim'];
        $fakultas = $validated['fakultas'];
        $prodi = $validated['prodi'];
        $angkatan = $validated['angkatan'];
        $jenisKelamin = $validated['jenis_kelamin'];

        $hasil = $this->srq20->score($pertanyaan, $jawaban);
        $total = $hasil['total'];
        $n = $pertanyaan->count();
        $kategori = Srq20Scoring::kategoriGangguan($total);
        $kategoriSlug = Srq20Scoring::kategoriSlug($kategori);
        $kesimpulan = Srq20Scoring::kesimpulanSkor($total, $n);
        $positifSkrining = $total >= 6;

        $copingEdukasi = CopingStrategy::query()
            ->published()
            ->forHasilKategori($kategoriSlug)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        HasilDiagnosa::create([
            'nama' => $nama,
            'umur' => $umur,
            'nim' => $nim,
            'fakultas' => $fakultas,
            'prodi' => $prodi,
            'angkatan' => $angkatan,
            'jenis_kelamin' => $jenisKelamin,
            'srq_total' => $total,
            'srq_detail' => $hasil['detail'],
            'srq_ambang' => 6,
            'srq_positif' => $positifSkrining,
            'kesimpulan' => $kesimpulan,
            'bobot_user' => json_encode($hasil['detail']),
        ]);

        return view('frontend.hasil', [
            'nama' => $nama,
            'umur' => $umur,
            'nim' => $nim,
            'fakultas' => $fakultas,
            'prodi' => $prodi,
            'angkatan' => $angkatan,
            'jenisKelamin' => $jenisKelamin,
            'srqTotal' => $total,
            'srqMax' => $n,
            'srqOrdered' => $hasil['ordered'],
            'srqKategori' => $kategori,
            'srqPositif' => $positifSkrining,
            'kesimpulan' => $kesimpulan,
            'copingEdukasi' => $copingEdukasi,
        ]);
    }
}
