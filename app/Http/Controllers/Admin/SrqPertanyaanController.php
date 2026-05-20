<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use Illuminate\Http\Request;

class SrqPertanyaanController extends Controller
{
    public function index()
    {
        $items = Gejala::query()->orderByRaw('COALESCE(urutan_srq, 255)')->orderBy('kode')->paginate(25);

        return view('admin.srq.index', compact('items'));
    }

    public function create()
    {
        return view('admin.srq.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => 'required|string|max:32|unique:gejalas,kode',
            'nama' => 'required|string|max:1000',
            'kategori' => 'nullable|string|max:120',
            'urutan_srq' => 'nullable|integer|min:1|max:20',
            'aktif' => 'sometimes|boolean',
        ]);
        $data['aktif'] = $request->boolean('aktif', true);
        $data['kategori'] = $data['kategori'] ?? null;

        Gejala::query()->create($data);

        return redirect()->route('admin.srq-pertanyaan.index')->with('success', 'Pertanyaan SRQ berhasil ditambahkan.');
    }

    public function edit(Gejala $gejala)
    {
        return view('admin.srq.edit', compact('gejala'));
    }

    public function update(Request $request, Gejala $gejala)
    {
        $data = $request->validate([
            'kode' => 'required|string|max:32|unique:gejalas,kode,'.$gejala->id,
            'nama' => 'required|string|max:1000',
            'kategori' => 'nullable|string|max:120',
            'urutan_srq' => 'nullable|integer|min:1|max:20',
            'aktif' => 'sometimes|boolean',
        ]);
        $data['aktif'] = $request->boolean('aktif', false);
        $data['kategori'] = $data['kategori'] ?? null;

        $gejala->update($data);

        return redirect()->route('admin.srq-pertanyaan.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(Gejala $gejala)
    {
        $gejala->delete();

        return redirect()->route('admin.srq-pertanyaan.index')->with('success', 'Pertanyaan dihapus.');
    }
}
