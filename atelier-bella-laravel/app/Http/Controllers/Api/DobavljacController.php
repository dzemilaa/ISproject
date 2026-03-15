<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dobavljac;
use App\Models\Nabavka;
use App\Models\Materijal;
use Illuminate\Http\Request;

class DobavljacController extends Controller
{
    // GET /api/dobavljac
    public function index()
    {
        return response()->json(Dobavljac::all());
    }

    // POST /api/dobavljac
    public function store(Request $request)
    {
        $d = new Dobavljac();
        $d->naziv   = $request->input('naziv');
        $d->telefon = $request->input('telefon');
        $d->email   = $request->input('email');
        $d->save();

        return response()->json(['poruka' => 'Dobavljač dodan.', 'dobavljacid' => $d->dobavljacid], 201);
    }

    // PUT /api/dobavljac/{id}
    public function update(Request $request, $id)
    {
        $d = Dobavljac::find($id);
        if (!$d) return response()->json(['poruka' => 'Nije pronađen.'], 404);

        $d->naziv   = $request->input('naziv', $d->naziv);
        $d->telefon = $request->input('telefon', $d->telefon);
        $d->email   = $request->input('email', $d->email);
        $d->save();

        return response()->json(['poruka' => 'Dobavljač ažuriran.']);
    }

    // DELETE /api/dobavljac/{id}
    public function destroy($id)
    {
        $d = Dobavljac::find($id);
        if (!$d) return response()->json(['poruka' => 'Nije pronađen.'], 404);
        $d->delete();
        return response()->json(['poruka' => 'Dobavljač obrisan.']);
    }

    // GET /api/dobavljac/nabavke
    public function getNabavke()
    {
        $nabavke = Nabavka::all()->map(function($n) {
            $materijal = Materijal::find($n->materijalid);
            $dobavljac = Dobavljac::find($n->dobavljacid);
            $data = $n->toArray();
            $data['nazivMaterijala'] = $materijal ? $materijal->naziv : null;
            $data['nazivDobavljaca'] = $dobavljac ? $dobavljac->naziv : null;
            return $data;
        });
        return response()->json($nabavke);
    }

    // POST /api/dobavljac/nabavke
    public function addNabavka(Request $request)
    {
        $n = new Nabavka();
        $n->materijalid   = $request->input('materijalid');
        $n->dobavljacid   = $request->input('dobavljacid');
        $n->kolicina      = $request->input('kolicina');
        $n->cena          = $request->input('cena');
        $n->datumnabavke  = now()->toDateString();
        $n->save();

        // Ažuriraj količinu materijala
        $materijal = Materijal::find($n->materijalid);
        if ($materijal) {
            $materijal->trenutnakolicina += $n->kolicina;
            $materijal->save();
        }

        return response()->json(['poruka' => 'Nabavka dodata.', 'nabavkaid' => $n->nabavkaid], 201);
    }
}
