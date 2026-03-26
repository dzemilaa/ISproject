<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Klijent;
use App\Models\Mere;
use Illuminate\Http\Request;
class KlijentController extends Controller
{
    public function index()
    {
        return response()->json(Klijent::all());
    }
    public function show($id)
    {
        $klijent = Klijent::find($id);
        if (!$klijent) return response()->json(['poruka' => 'Nije pronađen.'], 404);
        return response()->json($klijent);
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'ime'      => 'required|string',
            'prezime'  => 'required|string',
            'telefon'  => 'required|string',
            'email'    => 'required|string',
            'napomene' => 'nullable|string',
        ]);
        $klijent = Klijent::create($data);
        return response()->json(['poruka' => 'Klijent dodan.', 'klijentid' => $klijent->klijentid], 201);
    }
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'ime'      => 'required|string',
            'prezime'  => 'required|string',
            'telefon'  => 'required|string',
            'email'    => 'required|string',
            'napomene' => 'nullable|string',
        ]);
        $klijent = Klijent::find($id);
        if (!$klijent) return response()->json(['poruka' => 'Nije pronađen.'], 404);
        $klijent->fill($data)->save();
        return response()->json(['poruka' => 'Klijent ažuriran.']);
    }
    public function destroy($id)
    {
        $klijent = Klijent::find($id);
        if (!$klijent) return response()->json(['poruka' => 'Nije pronađen.'], 404);
        $klijent->delete();
        return response()->json(['poruka' => 'Klijent obrisan.']);
    }
    public function getMere($id)
    {
        $mere = Mere::where('klijentid', $id)->get();
        return response()->json($mere);
    }
    public function addMere(Request $request, $id)
    {
        $data = $request->validate([
            'tipodece'    => 'required|string',
            'obimgrudi'   => 'required|numeric|min:1|max:300',
            'obimstruka'  => 'required|numeric|min:1|max:300',
            'obimkukova'  => 'required|numeric|min:1|max:300',
            'duzinarukava'=> 'required|numeric|min:1|max:300',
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
    public function obrisiMere($id, $mereid)
    {
        $mere = Mere::where('klijentid', $id)->where('mereid', $mereid)->first();
        if (!$mere) return response()->json(['poruka' => 'Mere nisu pronađene.'], 404);
        $mere->delete();
        return response()->json(['poruka' => 'Mere obrisane.']);
    }
}
