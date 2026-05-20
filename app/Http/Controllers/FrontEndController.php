<?php

namespace App\Http\Controllers;

use App\Models\Gejala;
use Illuminate\Http\Request;

class FrontEndController extends Controller
{
    public function index()
    {
        return view('frontend.index');
    }

    public function tentang()
    {
        return view('frontend.tentang');
    }

    public function analisis()
    {
        $gejala = Gejala::forSkrining()->get();

        return view('frontend.analisis', compact('gejala'));
    }

    public function kontak(){
        return view('frontend.kontak');
    }

    public function hasil(Request $request) {

        

        return view('frontend.hasil');
    }
}
