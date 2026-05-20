<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CopingStrategy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CopingStrategyController extends Controller
{
    public function index()
    {
        $items = CopingStrategy::query()->orderBy('urutan')->orderByDesc('id')->paginate(20);

        return view('admin.coping.index', compact('items'));
    }

    public function create()
    {
        return view('admin.coping.create', [
            'jenisOptions' => CopingStrategy::jenisOptions(),
            'kategoriTargetOptions' => \App\Services\Srq20Scoring::kategoriTargetOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateCoping($request);
        $data['urutan'] = $data['urutan'] ?? 0;
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['is_published'] ? now() : null;

        if ($data['jenis'] === CopingStrategy::JENIS_GAMBAR) {
            $data['gambar_path'] = $request->file('gambar')->store('coping', 'public');
        }

        CopingStrategy::query()->create($data);

        return redirect()->route('admin.coping-strategies.index')->with('success', 'Materi edukasi coping ditambahkan.');
    }

    public function edit(CopingStrategy $coping_strategy)
    {
        return view('admin.coping.edit', [
            'item' => $coping_strategy,
            'jenisOptions' => CopingStrategy::jenisOptions(),
            'kategoriTargetOptions' => \App\Services\Srq20Scoring::kategoriTargetOptions(),
        ]);
    }

    public function update(Request $request, CopingStrategy $coping_strategy)
    {
        $data = $this->validateCoping($request, $coping_strategy);
        $data['urutan'] = $data['urutan'] ?? 0;
        $data['is_published'] = $request->boolean('is_published');

        if ($data['is_published'] && ! $coping_strategy->published_at) {
            $data['published_at'] = now();
        }
        if (! $data['is_published']) {
            $data['published_at'] = null;
        }

        if ($data['jenis'] === CopingStrategy::JENIS_GAMBAR && $request->hasFile('gambar')) {
            $this->deleteGambarFile($coping_strategy->gambar_path);
            $data['gambar_path'] = $request->file('gambar')->store('coping', 'public');
        } elseif ($data['jenis'] !== CopingStrategy::JENIS_GAMBAR) {
            $this->deleteGambarFile($coping_strategy->gambar_path);
            $data['gambar_path'] = null;
        } else {
            $data['gambar_path'] = $coping_strategy->gambar_path;
        }

        if ($data['jenis'] !== CopingStrategy::JENIS_VIDEO) {
            $data['url_video'] = null;
        }
        if ($data['jenis'] !== CopingStrategy::JENIS_ARTIKEL) {
            $data['isi'] = null;
        }

        $coping_strategy->update($data);

        return redirect()->route('admin.coping-strategies.index')->with('success', 'Data diperbarui.');
    }

    public function destroy(CopingStrategy $coping_strategy)
    {
        $this->deleteGambarFile($coping_strategy->gambar_path);
        $coping_strategy->delete();

        return redirect()->route('admin.coping-strategies.index')->with('success', 'Dihapus.');
    }

    private function validateCoping(Request $request, ?CopingStrategy $existing = null): array
    {
        $jenis = $request->input('jenis');

        $rules = [
            'nama' => 'required|string|max:255',
            'jenis' => ['required', Rule::in(array_keys(CopingStrategy::jenisOptions()))],
            'target_kategori' => ['required', Rule::in(array_keys(\App\Services\Srq20Scoring::kategoriTargetOptions()))],
            'deskripsi' => 'nullable|string|max:2000',
            'urutan' => 'nullable|integer|min:0|max:9999',
            'is_published' => 'sometimes|boolean',
        ];

        if ($jenis === CopingStrategy::JENIS_ARTIKEL) {
            $rules['isi'] = 'required|string';
        } else {
            $rules['isi'] = 'nullable|string';
        }

        if ($jenis === CopingStrategy::JENIS_VIDEO) {
            $rules['url_video'] = 'required|url|max:500';
        } else {
            $rules['url_video'] = 'nullable|url|max:500';
        }

        if ($jenis === CopingStrategy::JENIS_GAMBAR) {
            $gambarRule = $existing && $existing->gambar_path ? 'nullable' : 'required';
            $rules['gambar'] = $gambarRule.'|image|mimes:jpeg,jpg,png,webp,gif|max:5120';
        }

        return $request->validate($rules);
    }

    private function deleteGambarFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
