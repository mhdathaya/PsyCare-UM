<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HasilDiagnosa;
use Illuminate\Http\Request;

class HasilSkriningController extends Controller
{
    public function index(Request $request)
    {
        $q = HasilDiagnosa::query()->with('mahasiswa')->orderByDesc('id');
        if ($request->filled('cari')) {
            $c = '%'.$request->cari.'%';
            $q->where(function ($w) use ($c) {
                $w->where('nama', 'like', $c)
                    ->orWhere('nim', 'like', $c)
                    ->orWhere('fakultas', 'like', $c)
                    ->orWhere('prodi', 'like', $c);
            });
        }

        $items = $q->paginate(15)->withQueryString();

        return view('admin.hasil.index', compact('items'));
    }

    public function show(HasilDiagnosa $hasil_diagnosa)
    {
        $hasil_diagnosa->load('mahasiswa');

        return view('admin.hasil.show', ['item' => $hasil_diagnosa]);
    }

    public function destroy(HasilDiagnosa $hasil_diagnosa)
    {
        $hasil_diagnosa->delete();

        return redirect()->route('admin.hasil-skrining.index')->with('success', 'Hasil skrining dihapus.');
    }
}
