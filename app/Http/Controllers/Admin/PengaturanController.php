<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    private const KEYS = [
        'app_name',
        'app_tagline',
        'kontak_email',
        'kontak_whatsapp',
        'catatan_edukasi',
        'srq_ambang_batas',
    ];

    public function edit()
    {
        $settings = [];
        foreach (self::KEYS as $key) {
            $settings[$key] = Setting::getValue($key, '');
        }

        return view('admin.pengaturan.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $rules = [];
        foreach (self::KEYS as $key) {
            if ($key === 'srq_ambang_batas') {
                $rules[$key] = 'nullable|integer|min:1|max:20';
            } else {
                $rules[$key] = 'nullable|string|max:2000';
            }
        }
        $validated = $request->validate($rules);

        foreach (self::KEYS as $key) {
            $val = $validated[$key] ?? null;
            if ($key === 'srq_ambang_batas' && $val !== null && $val !== '') {
                Setting::setValue($key, (string) (int) $val);
            } else {
                Setting::setValue($key, $val);
            }
        }

        return redirect()->route('admin.pengaturan.edit')->with('success', 'Pengaturan disimpan.');
    }
}
