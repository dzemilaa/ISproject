<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Zadatak;
use App\Models\Narudzbina;
use App\Models\Klijent;
use Illuminate\Http\Request;

class ZadatakController extends Controller
{
    // GET /api/zadatak
    public function index()
    {
        $zadaci = Zadatak::all()->map(function($z) {
            $narudzbina = Narudzbina::find($z->narudzbinaid);
            $klijent = $narudzbina ? Klijent::find($narudzbina->klijentid) : null;
            $data = $z->toArray();
            $data['klijentImePrezime'] = $klijent ? $klijent->ime . ' ' . $klijent->prezime : null;
            return $data;
        });
        return response()->json($zadaci);
    }

    // POST /api/zadatak
    public function store(Request $request)
    {
        $z = new Zadatak();
        $z->narudzbinaid = $request->input('narudzbinaid');
        $z->opiszadatka  = $request->input('opiszadatka');
        $z->rok          = $request->input('rok');
        $z->status       = 'u toku';
        $z->save();

        return response()->json(['poruka' => 'Zadatak kreiran.', 'zadatakId' => $z->zadatakid], 201);
    }

    // PUT /api/zadatak/{id}
    public function update(Request $request, $id)
    {
        $z = Zadatak::find($id);
        if (!$z) return response()->json(['poruka' => 'Nije pronađen.'], 404);

        $z->status = $request->input('status', $z->status);
        $z->save();

        return response()->json(['poruka' => 'Zadatak ažuriran.']);
    }

    // DELETE /api/zadatak/{id}
    public function destroy($id)
    {
        $z = Zadatak::find($id);
        if (!$z) return response()->json(['poruka' => 'Nije pronađen.'], 404);
        $z->delete();
        return response()->json(['poruka' => 'Zadatak obrisan.']);
    }
}
