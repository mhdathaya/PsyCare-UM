<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SkoringPsikometrikController extends Controller
{
    /**
     * Referensi aturan penilaian SRQ-20 (skoring psikometrik) untuk admin.
     */
    public function index()
    {
        return view('admin.skoring-psikometrik.index');
    }
}
