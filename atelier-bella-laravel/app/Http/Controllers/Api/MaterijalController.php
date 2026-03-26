<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Materijal;
use Illuminate\Http\Request;
class MaterijalController extends Controller
{
    public function index()
    {
        return response()->json(Materijal::all());
    }
    public function show($id)
    {
        $m = Materijal::find($id);
        if (!$m) return response()->json(['poruka' => 'Nije pronađen.'], 404);
        return response()->json($m);
    }
    public function store(Request $request)
    {
        $m = new Materijal();
        $m->naziv              = $request->input('naziv');
        $m->tip                = $request->input('tip');
        $m->jedinicamere       = $request->input('jedinicamere');
        $m->cenapojedinici     = $request->input('cenapojedinici');
        $m->trenutnakolicina   = $request->input('trenutnakolicina');
        $m->minimalnakolicina  = $request->input('minimalnakolicina');
        $m->save();
        return response()->json(['poruka' => 'Materijal dodan.', 'materijalid' => $m->materijalid], 201);
    }
    public function update(Request $request, $id)
    {
        $m = Materijal::find($id);
        if (!$m) return response()->json(['poruka' => 'Nije pronađen.'], 404);
        $m->naziv             = $request->input('naziv', $m->naziv);
        $m->tip               = $request->input('tip', $m->tip);
        $m->jedinicamere      = $request->input('jedinicamere', $m->jedinicamere);
        $m->cenapojedinici    = $request->input('cenapojedinici', $m->cenapojedinici);
        $m->trenutnakolicina  = $request->input('trenutnakolicina', $m->trenutnakolicina);
        $m->minimalnakolicina = $request->input('minimalnakolicina', $m->minimalnakolicina);
        $m->save();
        return response()->json(['poruka' => 'Materijal ažuriran.']);
    }
    public function destroy($id)
    {
        $m = Materijal::find($id);
        if (!$m) return response()->json(['poruka' => 'Nije pronađen.'], 404);
        $m->delete();
        return response()->json(['poruka' => 'Materijal obrisan.']);
    }
}
