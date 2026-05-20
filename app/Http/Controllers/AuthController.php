<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function logout(Request $request)
    {
        $request->session()->flush();

        return redirect('/')->with('success', 'Berhasil logout.');
    }
}
