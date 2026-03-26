<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Zadatak;
use App\Models\Narudzbina;
use App\Models\Klijent;
use Illuminate\Http\Request;
class ZadatakController extends Controller
{
    public function index(Request $request)
    {
        $query = Zadatak::query();
        if ($request->header('X-Uloga') === 'krojac') {
            $korisnikId = $request->header('X-Korisnik-ID');
            $narudzbineIds = \App\Models\Narudzbina::where('korisnikid', $korisnikId)->pluck('narudzbinaid');
            $query->whereIn('narudzbinaid', $narudzbineIds);
        }
        $zadaci = $query->get()->map(function($z) {
            $narudzbina = Narudzbina::find($z->narudzbinaid);
            $klijent = $narudzbina ? Klijent::find($narudzbina->klijentid) : null;
            $data = $z->toArray();
            $data['klijentImePrezime'] = $klijent ? $klijent->ime . ' ' . $klijent->prezime : null;
            return $data;
        });
        return response()->json($zadaci);
    }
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
    public function update(Request $request, $id)
    {
        $z = Zadatak::find($id);
        if (!$z) return response()->json(['poruka' => 'Nije pronađen.'], 404);
        $z->status = $request->input('status', $z->status);
        $z->save();
        return response()->json(['poruka' => 'Zadatak ažuriran.']);
    }
    public function destroy($id)
    {
        $z = Zadatak::find($id);
        if (!$z) return response()->json(['poruka' => 'Nije pronađen.'], 404);
        $z->delete();
        return response()->json(['poruka' => 'Zadatak obrisan.']);
    }
}
