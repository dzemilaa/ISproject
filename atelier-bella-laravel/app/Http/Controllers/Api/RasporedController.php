<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Raspored;
use App\Models\Klijent;
use App\Models\Narudzbina;
use Illuminate\Http\Request;

class RasporedController extends Controller
{
    // GET /api/raspored
    public function index()
    {
        // Prikupljamo sve aktivne narudžbine
        $narudzbine = Narudzbina::where('status', '!=', 'završeno')
            ->where('status', '!=', 'otkazano')
            ->get();

        $raspored = [];

        foreach ($narudzbine as $n) {
            $klijent = Klijent::find($n->klijentid);
            $imeKlijenta = $klijent ? $klijent->ime . ' ' . $klijent->prezime : 'Nepoznat klijent';
            
            // Rok probe
            if ($n->rokprobe) {
                $raspored[] = [
                    'id'      => 'p-' . $n->narudzbinaid,
                    'naslov'  => "Proba: " . ($n->tipodece ?? 'Odeća') . " — " . $imeKlijenta,
                    'datum'   => $n->rokprobe,
                    'tip'     => 'proba',
                    'n_id'    => $n->narudzbinaid
                ];
            }
            
            // Rok izrade
            if ($n->rokizrade) {
                $raspored[] = [
                    'id'      => 'z-' . $n->narudzbinaid,
                    'naslov'  => "Izrada: " . ($n->tipodece ?? 'Odeća') . " — " . $imeKlijenta,
                    'datum'   => $n->rokizrade,
                    'tip'     => 'izrada',
                    'n_id'    => $n->narudzbinaid
                ];
            }

            // Rok isporuke
            if ($n->rokisporuke) {
                $raspored[] = [
                    'id'      => 'i-' . $n->narudzbinaid,
                    'naslov'  => "ISPORUKA: " . ($n->tipodece ?? 'Odeća') . " — " . $imeKlijenta,
                    'datum'   => $n->rokisporuke,
                    'tip'     => 'isporuka',
                    'n_id'    => $n->narudzbinaid
                ];
            }
        }

        // Sortiramo po datumu hronološki
        usort($raspored, function($a, $b) {
            return strtotime($a['datum']) - strtotime($b['datum']);
        });

        return response()->json($raspored);
    }

    // POST /api/raspored - Sada služi za brzo ažuriranje datuma narudžbine
    public function store(Request $request)
    {
        $nId = $request->input('narudzbinaid');
        $n = Narudzbina::find($nId);
        if (!$n) return response()->json(['poruka' => 'Narudžbina nije pronađena.'], 404);

        if ($request->has('datumprobe'))    $n->rokprobe    = $request->input('datumprobe');
        if ($request->has('datumizrade'))   $n->rokizrade   = $request->input('datumizrade');
        if ($request->has('datumisporuke')) $n->rokisporuke = $request->input('datumisporuke');
        
        $n->save();

        return response()->json(['poruka' => 'Datumi narudžbine su ažurirani.'], 200);
    }

    // Brisanje rasporeda više nema smisla jer se vuče iz narudžbina, 
    // možemo ostaviti prazno ili vratiti grešku
    public function destroy($id)
    {
        return response()->json(['poruka' => 'Nije moguće brisati stavku rasporeda direktno. Izmenite narudžbinu.'], 400);
    }
}
