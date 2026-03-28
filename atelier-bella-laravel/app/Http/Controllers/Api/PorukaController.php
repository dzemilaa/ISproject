<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Poruka;
use App\Models\Klijent;
use App\Models\Korisnik;
use Illuminate\Http\Request;
class PorukaController extends Controller
{
    public function index(Request $request)
    {
        $query = Poruka::query();
        if ($request->header('X-Uloga') === 'krojac') {
            $query->where('korisnikid', $request->header('X-Korisnik-ID'));
        }
        $poruke = $query->get()->map(function($p) {
            $klijent = Klijent::find($p->klijentid);
            $data = $p->toArray();
            $data['klijentImePrezime'] = $klijent ? $klijent->ime . ' ' . $klijent->prezime : null;
            $data['klijentEmail']      = $klijent ? $klijent->email : null;
            return $data;
        });
        return response()->json($poruke);
    }
    public function store(Request $request)
    {
        try {
            $p = new Poruka();
            $p->klijentid   = $request->input('klijentid');
            
            // Rešenje: Ako nam frontend pošalje loš ID, nađi prvog bilo kog korisnika iz baze
            $uId = $request->input('korisnikid');
            $korisnik = Korisnik::find($uId) ?: Korisnik::first();
            
            if (!$korisnik) {
                return response()->json(['greška' => 'Sistem nema nijednog registrovanog korisnika!'], 500);
            }

            $p->korisnikid  = $korisnik->korisnikid;
            $p->sadrzaj     = $request->input('sadrzaj');
            $p->datumslanja = now();
            $p->tipporuke   = $request->input('tipporuke', 'obaveštenje');
            $p->status      = 'poslato';
            $p->save();

            // Slanje emaila preko Laravel Mail sistema (Gmail SMTP)
            try {
                $klijent = Klijent::find($p->klijentid);
                if ($klijent && $klijent->email) {
                    \Illuminate\Support\Facades\Mail::raw($p->sadrzaj, function ($mail) use ($klijent) {
                        $mail->to($klijent->email)
                             ->subject('Atelier Bella - Obaveštenje');
                    });
                }
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('Email greška (SMTP):', ['error' => $e->getMessage()]);
                $p->status = 'greška pri slanju';
                $p->save();
                
                // Dodajemo ovo SAMO da vidimo TAČNU grešku Gmail-a
                return response()->json([
                    'poruka' => 'Poruka sačuvana, ali email nije poslat.',
                    'tehnicki_detalji' => $e->getMessage(),
                    'porukaid' => $p->porukaid
                ], 201);
            }

        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Greška baze pri čuvanju poruke:', ['error' => $e->getMessage()]);
            return response()->json(['greška' => 'Nije moguće sačuvati poruku.'], 500);
        }
    }
    public function destroy($id)
    {
        $p = Poruka::find($id);
        if (!$p) return response()->json(['poruka' => 'Nije pronađena.'], 404);
        $p->delete();
        return response()->json(['poruka' => 'Poruka obrisana.']);
    }
}
