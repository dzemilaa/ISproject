<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Placanje;
use App\Models\Narudzbina;
use App\Models\Klijent;
use Illuminate\Http\Request;

class PlacanjeController extends Controller
{
    // GET /api/placanje
    public function index()
    {
        $placanja = Placanje::all()->map(function($p) {
            $narudzbina = Narudzbina::find($p->narudzbinaid);
            $klijent = $narudzbina ? Klijent::find($narudzbina->klijentid) : null;
            $data = $p->toArray();
            $data['klijentImePrezime'] = $klijent ? $klijent->ime . ' ' . $klijent->prezime : null;
            return $data;
        });
        return response()->json($placanja);
    }

    // POST /api/placanje
    public function store(Request $request)
    {
        $p = new Placanje();
        $p->narudzbinaid  = $request->input('narudzbinaid');
        $p->iznos         = $request->input('iznos');
        $p->tipplacanja   = $request->input('tipplacanja');
        $p->datumplacanja = now()->toDateString();
        $p->status        = $request->input('status', 'neplaćeno');
        $p->save();

        return response()->json(['poruka' => 'Plaćanje kreirano.', 'placanjeid' => $p->placanjeid], 201);
    }

    // PUT /api/placanje/{id}
    public function update(Request $request, $id)
    {
        $p = Placanje::find($id);
        if (!$p) return response()->json(['poruka' => 'Nije pronađeno.'], 404);

        $p->status = $request->input('status', $p->status);
        $p->save();

        return response()->json(['poruka' => 'Plaćanje ažurirano.']);
    }
}
