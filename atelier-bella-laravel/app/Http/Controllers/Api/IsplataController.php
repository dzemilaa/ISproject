<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Isplata;
use Illuminate\Http\Request;
class IsplataController extends Controller
{
    public function index()
    {
        return response()->json(Isplata::orderBy('created_at', 'desc')->get());
    }
    public function store(Request $request)
    {
        $request->validate([
            'id_radnika' => 'required|integer',
            'ime'        => 'required|string|max:255',
            'iznos'      => 'required|numeric|min:1',
            'mesec'      => 'required|string|max:7',
        ]);
        $postoji = Isplata::where('id_radnika', $request->id_radnika)
            ->where('mesec', $request->mesec)
            ->exists();
        if ($postoji) {
            return response()->json([
                'greska' => 'Radnik je već isplaćen za ovaj mesec.'
            ], 409);
        }
        $isplata = Isplata::create($request->all());
        return response()->json($isplata, 201);
    }
}
