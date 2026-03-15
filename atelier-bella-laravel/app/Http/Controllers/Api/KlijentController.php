<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Klijent;
use App\Models\Mere;
use Illuminate\Http\Request;

class KlijentController extends Controller
{
    // GET /api/klijent
    public function index()
    {
        return response()->json(Klijent::all());
    }

    // GET /api/klijent/{id}
    public function show($id)
    {
        $klijent = Klijent::find($id);
        if (!$klijent) return response()->json(['poruka' => 'Nije pronađen.'], 404);
        return response()->json($klijent);
    }

    // POST /api/klijent
    public function store(Request $request)
    {
        $data = $request->validate([
            'ime'      => 'required|string',
            'prezime'  => 'required|string',
            'telefon'  => 'nullable|string',
            'email'    => 'nullable|string',
            'napomene' => 'nullable|string',
        ]);
        $klijent = Klijent::create($data);
        return response()->json(['poruka' => 'Klijent dodan.', 'klijentid' => $klijent->klijentid], 201);
    }

    // PUT /api/klijent/{id}
    public function update(Request $request, $id)
    {
        $klijent = Klijent::find($id);
        if (!$klijent) return response()->json(['poruka' => 'Nije pronađen.'], 404);
        $klijent->fill($request->all())->save();
        return response()->json(['poruka' => 'Klijent ažuriran.']);
    }

    // DELETE /api/klijent/{id}
    public function destroy($id)
    {
        $klijent = Klijent::find($id);
        if (!$klijent) return response()->json(['poruka' => 'Nije pronađen.'], 404);
        $klijent->delete();
        return response()->json(['poruka' => 'Klijent obrisan.']);
    }

    // GET /api/klijent/{id}/mere
    public function getMere($id)
    {
        $mere = Mere::where('klijentid', $id)->get();
        return response()->json($mere);
    }

    // POST /api/klijent/{id}/mere
    public function addMere(Request $request, $id)
    {
        $data = $request->validate([
            'tipodece'    => 'required|string',
            'obimgrudi'   => 'required|numeric',
            'obimstruka'  => 'required|numeric',
            'obimkukova'  => 'required|numeric',
            'duzinarukava'=> 'required|numeric',
        ]);

        $mere = new Mere();
        $mere->klijentid     = $id;
        $mere->tipodece      = $data['tipodece'];
        $mere->obimgrudi     = $data['obimgrudi'];
        $mere->obimstruka    = $data['obimstruka'];
        $mere->obimkukova    = $data['obimkukova'];
        $mere->duzinarukava  = $data['duzinarukava'];
        $mere->datumunosa    = now()->toDateString();
        $mere->save();

        return response()->json(['poruka' => 'Mere sačuvane.', 'mereid' => $mere->mereid], 201);
    }
}
