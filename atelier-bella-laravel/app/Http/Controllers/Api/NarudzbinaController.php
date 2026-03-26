<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Narudzbina;
use App\Models\IzmenaNarudzbine;
use App\Models\Klijent;
use Illuminate\Http\Request;
class NarudzbinaController extends Controller
{
    public function index(Request $request)
    {
        $query = Narudzbina::query();        if ($request->header('X-Uloga') === 'krojac') {            $query->where('korisnikid', $request->header('X-Korisnik-ID'));        }        $narudzbine = $query->get()->map(function($n) {
            $klijent = Klijent::find($n->klijentid);
            $korisnik = \App\Models\Korisnik::find($n->korisnikid);
            $data = $n->toArray();
            $data['klijentImePrezime'] = $klijent ? $klijent->ime . ' ' . $klijent->prezime : null;
            $data['krojacIme'] = $korisnik ? $korisnik->ime . ' ' . $korisnik->prezime : 'Nepoznat krojač';
            return $data;
        });
        return response()->json($narudzbine);
    }
    public function show($id)
    {
        $n = Narudzbina::find($id);
        if (!$n) return response()->json(['poruka' => 'Nije pronađena.'], 404);
        return response()->json($n);
    }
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
        $n->cena           = $request->input('cena', 0);
        $n->save();
        $placanje = new \App\Models\Placanje();
        $placanje->narudzbinaid  = $n->narudzbinaid;
        $placanje->iznos         = $n->cena;
        $placanje->tipplacanja   = 'sve'; 
        $placanje->datumplacanja = now()->toDateString(); 
        $placanje->status        = 'neplaćeno';
        $placanje->save();
        return response()->json(['poruka' => 'Narudžbina kreirana.', 'narudzbinaid' => $n->narudzbinaid], 201);
    }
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
    public function destroy($id)
    {
        $n = Narudzbina::find($id);
        if (!$n) return response()->json(['poruka' => 'Nije pronađena.'], 404);
        $n->delete();
        return response()->json(['poruka' => 'Narudžbina obrisana.']);
    }
    public function getIzmene($id)
    {
        $izmene = IzmenaNarudzbine::where('narudzbinaid', $id)
            ->orderBy('izmenaid')
            ->get();
        return response()->json($izmene);
    }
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
    public function getPotrosnja($id)
    {
        $potrosnje = \App\Models\Potrosnja::with('materijal')
            ->where('narudzbinaid', $id)
            ->get();
        $potrosnje->transform(function($p) {
            if ($p->materijal) {
                $ukKolicina = \Illuminate\Support\Facades\DB::table('nabavke')->where('materijalid', $p->materijalid)->sum('kolicina');
                $ukCena = \Illuminate\Support\Facades\DB::table('nabavke')->where('materijalid', $p->materijalid)->sum('cena');
                $stvarnaCena = $p->materijal->cenapojedinici;
                if ($ukKolicina > 0) {
                    $stvarnaCena = $ukCena / $ukKolicina;
                }
                $p->materijal->izracunata_cena = round($stvarnaCena, 2);
            }
            return $p;
        });
        return response()->json($potrosnje);
    }
    public function addPotrosnja(Request $request, $id)
    {
        $n = Narudzbina::find($id);
        if (!$n) return response()->json(['poruka' => 'Narudžbina nije pronađena.'], 404);
        $materijalId = $request->input('materijalid');
        $kolicina = $request->input('kolicina');
        if (!$materijalId || !$kolicina || $kolicina <= 0) {
            return response()->json(['poruka' => 'Neispravni podaci (materijal ili količina).'], 400);
        }
        $materijal = \App\Models\Materijal::find($materijalId);
        if (!$materijal) return response()->json(['poruka' => 'Materijal nije pronađen.'], 404);
        if ($materijal->trenutnakolicina < $kolicina) {
            return response()->json(['poruka' => 'Nema dovoljno materijala na stanju! Trenutno: ' . $materijal->trenutnakolicina . ' ' . $materijal->jedinicamere], 400);
        }
        $potrosnja = new \App\Models\Potrosnja();
        $potrosnja->narudzbinaid = $id;
        $potrosnja->materijalid = $materijalId;
        $potrosnja->kolicina = $kolicina;
        $potrosnja->save();
        $materijal->trenutnakolicina -= $kolicina;
        $materijal->save();
        return response()->json(['poruka' => 'Utrošak uspešno dodat.', 'potrosnjaid' => $potrosnja->potrosnjaid], 201);
    }
    public function getPrilozi($id)
    {
        $prilozi = \App\Models\PrilogNarudzbine::where('narudzbinaid', $id)
            ->orderBy('datum_kreiranja', 'desc')
            ->get();
        $prilozi->transform(function($p) {
            $p->full_url = url($p->putanja_slike);
            return $p;
        });
        return response()->json($prilozi);
    }
    public function addPrilog(Request $request, $id)
    {
        $n = Narudzbina::find($id);
        if (!$n) return response()->json(['poruka' => 'Nije pronađena.'], 404);
        if (!$request->hasFile('slika')) {
            return response()->json(['poruka' => 'Fotografija slika je obavezna.'], 400);
        }
        $file = $request->file('slika');
        $fileName = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
        $file->move(public_path('uploads'), $fileName);
        $prilog = new \App\Models\PrilogNarudzbine();
        $prilog->narudzbinaid = $id;
        $prilog->tip = $request->input('tip', 'skica'); 
        $prilog->faza = $request->input('faza', null);
        $prilog->putanja_slike = 'uploads/' . $fileName;
        $prilog->napomena = $request->input('napomena', '');
        $prilog->datum_kreiranja = now();
        $prilog->save();
        $prilog->full_url = url($prilog->putanja_slike);
        return response()->json(['poruka' => 'Prilog uspešno dodat.', 'prilog' => $prilog], 201);
    }
}
