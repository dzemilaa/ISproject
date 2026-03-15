<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Korisnik;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    // POST /api/auth/login
    public function login(Request $request)
    {
        $data = $request->validate([
            'korisnickoIme' => 'required|string',
            'lozinka'       => 'required|string',
        ]);

        $korisnik = Korisnik::where('korisnickoime', $data['korisnickoIme'])
                            ->where('lozinka', $data['lozinka'])
                            ->first();

        if (!$korisnik) {
            return response()->json(['poruka' => 'Pogrešno korisničko ime ili lozinka.'], 401);
        }

        return response()->json([
            'korisnikid'    => $korisnik->korisnikid,
            'ime'           => $korisnik->ime,
            'prezime'       => $korisnik->prezime,
            'uloga'         => $korisnik->uloga,
            'korisnickoime' => $korisnik->korisnickoime,
        ]);
    }
}
