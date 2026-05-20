<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $q = Mahasiswa::query()->orderByDesc('id');
        if ($request->filled('cari')) {
            $c = '%'.$request->cari.'%';
            $q->where(function ($w) use ($c) {
                $w->where('nim', 'like', $c)->orWhere('nama', 'like', $c)->orWhere('prodi', 'like', $c);
            });
        }

        $items = $q->paginate(20)->withQueryString();

        return view('admin.mahasiswa.index', compact('items'));
    }

    public function create()
    {
        return view('admin.mahasiswa.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nim' => 'required|string|max:32|unique:mahasiswas,nim',
            'nama' => 'required|string|max:255',
            'prodi' => 'nullable|string|max:255',
            'angkatan' => 'nullable|string|max:8',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:32',
        ]);

        Mahasiswa::query()->create($data);

        return redirect()->route('admin.mahasiswas.index')->with('success', 'Mahasiswa ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view('admin.mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate([
            'nim' => 'required|string|max:32|unique:mahasiswas,nim,'.$mahasiswa->id,
            'nama' => 'required|string|max:255',
            'prodi' => 'nullable|string|max:255',
            'angkatan' => 'nullable|string|max:8',
            'email' => 'nullable|email|max:255',
            'telepon' => 'nullable|string|max:32',
        ]);

        $mahasiswa->update($data);

        return redirect()->route('admin.mahasiswas.index')->with('success', 'Data mahasiswa diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()->route('admin.mahasiswas.index')->with('success', 'Data dihapus.');
    }
}
