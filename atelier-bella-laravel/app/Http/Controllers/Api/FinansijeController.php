<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Klijent;
use App\Models\Narudzbina;
use App\Models\Materijal;
use App\Models\Placanje;
use App\Models\Nabavka;
use App\Models\Isplata;
use Illuminate\Http\Request;
class FinansijeController extends Controller
{
    public function dashboard(Request $request)
    {
        $isKrojac = $request->header('X-Uloga') === 'krojac';
        $korisnikId = $request->header('X-Korisnik-ID');
        $ukupnoKlijenata  = Klijent::count();
        $narudzbineQuery = Narudzbina::query();
        if ($isKrojac) {
            $narudzbineQuery->where('korisnikid', $korisnikId);
        }
        $ukupnoNarudzbina = $narudzbineQuery->count();
        $niskeZalihe      = Materijal::whereRaw('trenutnakolicina < minimalnakolicina')->count();
        $placanjeQuery = Placanje::where('status', '!=', 'plaćeno');
        if ($isKrojac) {
            $narudzbineIds = Narudzbina::where('korisnikid', $korisnikId)->pluck('narudzbinaid');
            $placanjeQuery->whereIn('narudzbinaid', $narudzbineIds);
        }
        $neplaceno = $placanjeQuery->count();
        $prihod = Placanje::where('status', 'plaćeno')->sum('iznos');
        $rashodNabavke = Nabavka::sum('cena');
        $rashodPlate = Isplata::sum('iznos');
        $ukupnoOdlivi = $rashodNabavke + $rashodPlate;
        $dobit        = $prihod - $ukupnoOdlivi;
        $recentNarudzbineQuery = Narudzbina::orderBy('narudzbinaid', 'desc');
        if ($isKrojac) {
            $recentNarudzbineQuery->where('korisnikid', $korisnikId);
        }
        $recentNarudzbine = $recentNarudzbineQuery->limit(5)->get()->map(function ($n) {
            $klijent = Klijent::find($n->klijentid);
                $data = $n->toArray();
                $data['klijentImePrezime'] = $klijent
                    ? $klijent->ime . ' ' . $klijent->prezime
                    : null;
                return $data;
            });
        return response()->json([
            'ukupnoklijenata'   => $ukupnoKlijenata,
            'ukupnonarudzbina'  => $ukupnoNarudzbina,
            'niskezalihe'       => $niskeZalihe,
            'neplaceno'         => $neplaceno,
            'prihod'            => (float) $prihod,
            'rashod_nabavke'    => (float) $rashodNabavke,
            'rashod_plate'      => (float) $rashodPlate,
            'ukupno_odlivi'     => (float) $ukupnoOdlivi,
            'dobit'             => (float) $dobit,
            'recentnarudzbine'  => $recentNarudzbine,
        ]);
    }
    public function analitika(Request $request)
    {
        if ($request->header('X-Uloga') !== 'šef' && $request->header('X-Uloga') !== 'sef') {
            return response()->json(['poruka' => 'Zabranjeno'], 403);
        }
        $po_mesecima = Narudzbina::whereIn('status', ['završeno', 'isporučeno', 'završena', 'isporučena'])
            ->selectRaw("TO_CHAR(datumkreiranja, 'YYYY-MM') as mesec, count(*) as broj")
            ->groupBy('mesec')
            ->orderBy('mesec')
            ->get();
        $tipovi_odece = Narudzbina::selectRaw('tipodece as tip, count(*) as broj')
            ->groupBy('tipodece')
            ->orderByDesc('broj')
            ->limit(5)
            ->get();
        $utrosak_materijala = \Illuminate\Support\Facades\DB::table('potrosnja')
            ->join('materijali', 'potrosnja.materijalid', '=', 'materijali.materijalid')
            ->selectRaw('materijali.naziv as materijal, materijali.jedinicamere as jm, sum(potrosnja.kolicina) as ukupno')
            ->groupBy('materijali.naziv', 'materijali.jedinicamere')
            ->orderByDesc('ukupno')
            ->limit(5)
            ->get();
        $prosecan_rok = Narudzbina::whereIn('status', ['završeno', 'isporučeno', 'završena', 'isporučena'])
            ->selectRaw('avg(rokisporuke - datumkreiranja) as prosek')
            ->first();
        $klijenti = Klijent::selectRaw('klijenti.klijentid, klijenti.ime, klijenti.prezime, count(narudzbine.narudzbinaid) as broj_narudzbina, sum(narudzbine.cena) as ukupna_vrednost')
            ->leftJoin('narudzbine', 'klijenti.klijentid', '=', 'narudzbine.klijentid')
            ->groupBy('klijenti.klijentid', 'klijenti.ime', 'klijenti.prezime')
            ->orderByDesc('ukupna_vrednost')
            ->limit(5)
            ->get();
        return response()->json([
            'po_mesecima' => $po_mesecima,
            'tipovi_odece' => $tipovi_odece,
            'utrosak_materijala' => $utrosak_materijala,
            'prosecan_rok_izrade' => round($prosecan_rok->prosek ?? 0, 1),
            'top_klijenti' => $klijenti
        ]);
    }
}
