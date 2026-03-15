<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Korisnik;
use Illuminate\Http\Request;

class KorisnikController extends Controller
{
    // GET /api/korisnik
    public function index()
    {
        return response()->json(Korisnik::all());
    }

    // GET /api/korisnik/{id}
    public function show($id)
    {
        $k = Korisnik::find($id);
        if (!$k) return response()->json(['poruka' => 'Nije pronađen.'], 404);
        return response()->json($k);
    }

    // POST /api/korisnik
    public function store(Request $request)
    {
        $data = $request->validate([
            'ime'           => 'required|string',
            'prezime'       => 'required|string',
            'uloga'         => 'required|string',
            'korisnickoime' => 'required|string',
            'lozinka'       => 'required|string',
        ]);

        $k = new Korisnik();
        $k->ime           = $data['ime'];
        $k->prezime       = $data['prezime'];
        $k->uloga         = $data['uloga'];
        $k->korisnickoime = $data['korisnickoime'];
        $k->lozinka       = $data['lozinka'];
        $k->save();

        return response()->json(['poruka' => 'Korisnik dodan.', 'korisnikid' => $k->korisnikid], 201);
    }

    // PUT /api/korisnik/{id}
    public function update(Request $request, $id)
    {
        $k = Korisnik::find($id);
        if (!$k) return response()->json(['poruka' => 'Nije pronađen.'], 404);

        $k->ime           = $request->input('ime', $k->ime);
        $k->prezime       = $request->input('prezime', $k->prezime);
        $k->uloga         = $request->input('uloga', $k->uloga);
        $k->korisnickoime = $request->input('korisnickoime', $k->korisnickoime);

        $lozinka = $request->input('lozinka');
        if ($lozinka) {
            $k->lozinka = $lozinka;
        }
        $k->save();

        return response()->json(['poruka' => 'Korisnik ažuriran.']);
    }

    // DELETE /api/korisnik/{id}
    public function destroy($id)
    {
        $k = Korisnik::find($id);
        if (!$k) return response()->json(['poruka' => 'Nije pronađen.'], 404);
        $k->delete();
        return response()->json(['poruka' => 'Korisnik obrisan.']);
    }
}
