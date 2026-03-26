<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Placanje;
use App\Models\Narudzbina;
use App\Models\Klijent;
use Illuminate\Http\Request;
class PlacanjeController extends Controller
{
    public function index(Request $request)
    {
        $query = Placanje::query();
        if ($request->header('X-Uloga') === 'krojac') {
            $korisnikId = $request->header('X-Korisnik-ID');
            $narudzbineIds = \App\Models\Narudzbina::where('korisnikid', $korisnikId)->pluck('narudzbinaid');
            $query->whereIn('narudzbinaid', $narudzbineIds);
        }
        $placanja = $query->get()->map(function($p) {
            $narudzbina = Narudzbina::find($p->narudzbinaid);
            $klijent = $narudzbina ? Klijent::find($narudzbina->klijentid) : null;
            $data = $p->toArray();
            $data['klijentImePrezime'] = $klijent ? $klijent->ime . ' ' . $klijent->prezime : null;
            $data['tipOdece'] = $narudzbina ? $narudzbina->tipodece : 'Nepoznato';
            return $data;
        });
        return response()->json($placanja);
    }
    public function store(Request $request)
    {
        $narudzbinaid = $request->input('narudzbinaid');
        $iznos = $request->input('iznos');
        $neplaceno = Placanje::where('narudzbinaid', $narudzbinaid)
            ->where('status', 'neplaćeno')
            ->first();
        if (!$neplaceno) {
            return response()->json(['poruka' => 'Ova narudžbina je već u potpunosti plaćena ili uopšte nema dugovanja!', 'message' => 'Ova narudžbina je već u potpunosti plaćena!'], 400);
        }
        if ($iznos > $neplaceno->iznos) {
            return response()->json(['poruka' => 'Iznos za uplatu (' . $iznos . ' RSD) je veći od preostalog duga koji iznosi ' . $neplaceno->iznos . ' RSD.', 'message' => 'Uplata premašuje dug!'], 400);
        }
        $p = new Placanje();
        $p->narudzbinaid  = $narudzbinaid;
        $p->iznos         = $iznos;
        $p->tipplacanja   = $request->input('tipplacanja', 'kapara');
        $p->datumplacanja = now()->toDateString();
        $p->status        = 'plaćeno'; 
        $p->save();
        $neplaceno->iznos -= $iznos;
        if ($neplaceno->iznos <= 0) {
            $neplaceno->delete();
        } else {
            $neplaceno->save();
        }
        return response()->json(['poruka' => 'Plaćanje kreirano.', 'placanjeid' => $p->placanjeid], 201);
    }
    public function update(Request $request, $id)
    {
        $p = Placanje::find($id);
        if (!$p) return response()->json(['poruka' => 'Nije pronađeno.'], 404);
        $p->status = $request->input('status', $p->status);
        $p->save();
        return response()->json(['poruka' => 'Plaćanje ažurirano.']);
    }
}
