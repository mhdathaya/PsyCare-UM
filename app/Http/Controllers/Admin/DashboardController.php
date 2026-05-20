<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CopingStrategy;
use App\Models\Gejala;
use App\Models\HasilDiagnosa;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'countSrq' => Gejala::query()->count(),
            'countCoping' => CopingStrategy::query()->count(),
            'countCopingTerbit' => CopingStrategy::query()->where('is_published', true)->count(),
            'countHasil' => HasilDiagnosa::query()->count(),
        ]);
    }
}
