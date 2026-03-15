<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Poruka;
use App\Models\Klijent;
use Illuminate\Http\Request;

class PorukaController extends Controller
{
    // GET /api/poruka
    public function index()
    {
        $poruke = Poruka::all()->map(function($p) {
            $klijent = Klijent::find($p->klijentid);
            $data = $p->toArray();
            $data['klijentImePrezime'] = $klijent ? $klijent->ime . ' ' . $klijent->prezime : null;
            $data['klijentEmail']      = $klijent ? $klijent->email : null;
            return $data;
        });
        return response()->json($poruke);
    }

    // POST /api/poruka
    public function store(Request $request)
    {
        $p = new Poruka();
        $p->klijentid   = $request->input('klijentid');
        $p->korisnikid  = $request->input('korisnikid');
        $p->sadrzaj     = $request->input('sadrzaj');
        $p->datumslanja = now();
        $p->tipporuke   = $request->input('tipporuke', 'obaveštenje');
        $p->status      = 'poslato';
        $p->save();

        return response()->json(['poruka' => 'Poruka poslana.', 'porukaid' => $p->porukaid], 201);
    }

    // DELETE /api/poruka/{id}
    public function destroy($id)
    {
        $p = Poruka::find($id);
        if (!$p) return response()->json(['poruka' => 'Nije pronađena.'], 404);
        $p->delete();
        return response()->json(['poruka' => 'Poruka obrisana.']);
    }
}
