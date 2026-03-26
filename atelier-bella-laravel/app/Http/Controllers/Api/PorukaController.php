<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Poruka;
use App\Models\Klijent;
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
        $p = new Poruka();
        $p->klijentid   = $request->input('klijentid');
        $p->korisnikid  = $request->input('korisnikid');
        $p->sadrzaj     = $request->input('sadrzaj');
        $p->datumslanja = now();
        $p->tipporuke   = $request->input('tipporuke', 'obaveštenje');
        $p->status      = 'poslato';
        $p->save();
        try {
            $klijent = Klijent::find($p->klijentid);
            if ($klijent && $klijent->email) {
                \Illuminate\Support\Facades\Mail::raw($p->sadrzaj, function ($mail) use ($klijent) {
                    $mail->to($klijent->email)
                         ->subject('Atelier Bella - Obaveštenje');
                });
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Greška pri slanju emaila:', ['error' => $e->getMessage()]);
            $p->status = 'greška pri slanju';
            $p->save();
        }
        return response()->json(['poruka' => 'Poruka poslana.', 'porukaid' => $p->porukaid], 201);
    }
    public function destroy($id)
    {
        $p = Poruka::find($id);
        if (!$p) return response()->json(['poruka' => 'Nije pronađena.'], 404);
        $p->delete();
        return response()->json(['poruka' => 'Poruka obrisana.']);
    }
}
