<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Narudzbina;
use App\Models\IzmenaNarudzbine;
use App\Models\Klijent;
use Illuminate\Http\Request;

class NarudzbinaController extends Controller
{
    // GET /api/narudzbina
    public function index()
    {
        $narudzbine = Narudzbina::all()->map(function($n) {
            $klijent = Klijent::find($n->klijentid);
            $data = $n->toArray();
            $data['klijentImePrezime'] = $klijent ? $klijent->ime . ' ' . $klijent->prezime : null;
            return $data;
        });
        return response()->json($narudzbine);
    }

    // GET /api/narudzbina/{id}
    public function show($id)
    {
        $n = Narudzbina::find($id);
        if (!$n) return response()->json(['poruka' => 'Nije pronađena.'], 404);
        return response()->json($n);
    }

    // POST /api/narudzbina
    public function store(Request $request)
    {
        $n = new Narudzbina();
        $n->klijentid      = $request->input('klijentid');
        $n->korisnikid     = $request->input('korisnikid');
        $n->tipodece       = $request->input('tipodece');
        $n->datumkreiranja = now()->toDateString();
        $n->rokprobe       = $request->input('rokprobe');
        $n->rokizrade      = $request->input('rokizrade');
        $n->rokisporuke    = $request->input('rokisporuke');
        $n->status         = 'u obradi';
        $n->napomene       = $request->input('napomene');
        $n->cena           = $request->input('cena');
        $n->save();

        return response()->json(['poruka' => 'Narudžbina kreirana.', 'narudzbinaid' => $n->narudzbinaid], 201);
    }

    // PUT /api/narudzbina/{id}
    public function update(Request $request, $id)
    {
        $n = Narudzbina::find($id);
        if (!$n) return response()->json(['poruka' => 'Nije pronađena.'], 404);

        $n->klijentid   = $request->input('klijentid', $n->klijentid);
        $n->korisnikid  = $request->input('korisnikid', $n->korisnikid);
        $n->tipodece    = $request->input('tipodece', $n->tipodece);
        $n->rokprobe    = $request->input('rokprobe', $n->rokprobe);
        $n->rokizrade   = $request->input('rokizrade', $n->rokizrade);
        $n->rokisporuke = $request->input('rokisporuke', $n->rokisporuke);
        $n->status      = $request->input('status', $n->status);
        $n->napomene    = $request->input('napomene', $n->napomene);
        $n->cena        = $request->input('cena', $n->cena);
        $n->save();

        return response()->json(['poruka' => 'Narudžbina ažurirana.']);
    }

    // DELETE /api/narudzbina/{id}
    public function destroy($id)
    {
        $n = Narudzbina::find($id);
        if (!$n) return response()->json(['poruka' => 'Nije pronađena.'], 404);
        $n->delete();
        return response()->json(['poruka' => 'Narudžbina obrisana.']);
    }

    // GET /api/narudzbina/{id}/izmene
    public function getIzmene($id)
    {
        $izmene = IzmenaNarudzbine::where('narudzbinaid', $id)
            ->orderBy('izmenaid')
            ->get();
        return response()->json($izmene);
    }

    // POST /api/narudzbina/{id}/izmene
    public function addIzmena(Request $request, $id)
    {
        $n = Narudzbina::find($id);
        if (!$n) return response()->json(['poruka' => 'Nije pronađena.'], 404);

        $izmena = new IzmenaNarudzbine();   
        $izmena->narudzbinaid = $id;
        $izmena->opisizmene   = $request->input('opisizmene');
        $izmena->datumizmene  = now()->toDateString();
        $izmena->save();

        return response()->json(['poruka' => 'Izmena zabilježena.', 'izmenaid' => $izmena->izmenaid], 201);
    }
}
