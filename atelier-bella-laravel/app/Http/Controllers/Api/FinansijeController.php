<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Klijent;
use App\Models\Narudzbina;
use App\Models\Materijal;
use App\Models\Placanje;
use Illuminate\Http\Request;

class FinansijeController extends Controller
{
    // GET /api/finansije/dashboard
    public function dashboard()
    {
        $ukupnoKlijenata  = Klijent::count();
        $ukupnoNarudzbina = Narudzbina::count();
        
        $niskeZalihe = Materijal::whereRaw('trenutnakolicina < minimalnakolicina')->count();
        
        $neplaceno = Placanje::where('status', '!=', 'plaćeno')->count();

        $recentNarudzbine = Narudzbina::orderBy('narudzbinaid', 'desc')
            ->limit(5)
            ->get()
            ->map(function($n) {
                $klijent = Klijent::find($n->klijentid);
                $data = $n->toArray();
                $data['klijentImePrezime'] = $klijent ? $klijent->ime . ' ' . $klijent->prezime : null;
                return $data;
            });

        return response()->json([
            'ukupnoklijenata'  => $ukupnoKlijenata,
            'ukupnonarudzbina' => $ukupnoNarudzbina,
            'niskezalihe'      => $niskeZalihe,
            'neplaceno'        => $neplaceno,
            'recentnarudzbine' => $recentNarudzbine,
        ]);
    }
}
