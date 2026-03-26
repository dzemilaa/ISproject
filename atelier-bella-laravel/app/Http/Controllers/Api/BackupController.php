<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class BackupController extends Controller
{
    public function export(Request $request)
    {
        if ($request->header('X-Uloga') !== 'šef' && $request->header('X-Uloga') !== 'sef') {
            return response()->json(['poruka' => 'Zabranjeno - samo šef može preuzeti backup.'], 403);
        }
        $backup = [
            'info' => [
                'app' => 'Atelier Bella',
                'datum' => now()->toDateTimeString(),
                'verzija' => '1.0',
            ],
            'korisnici'        => DB::table('korisnici')->get(),
            'klijenti'         => DB::table('klijenti')->get(),
            'mere'             => DB::table('mere')->get(),
            'narudzbine'       => DB::table('narudzbine')->get(),
            'izmene_narudzbine'=> DB::table('izmene_narudzbine')->get(),
            'placanja'         => DB::table('placanja')->get(),
            'rasporedi'        => DB::table('rasporedi')->get(),
            'zadaci'           => DB::table('zadaci')->get(),
            'materijali'       => DB::table('materijali')->get(),
            'dobavljaci'       => DB::table('dobavljaci')->get(),
            'nabavke'          => DB::table('nabavke')->get(),
            'potrosnja'        => DB::table('potrosnja')->get(),
            'poruke'           => DB::table('poruke')->get(),
            'isplate'          => DB::table('isplate')->get(),
        ];
        $filename = 'atelier_bella_backup_' . now()->format('Y-m-d_H-i-s') . '.json';
        return response()->json($backup)
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Type', 'application/json');
    }
    public function import(Request $request)
    {
        if ($request->header('X-Uloga') !== 'šef' && $request->header('X-Uloga') !== 'sef') {
            return response()->json(['poruka' => 'Zabranjeno - samo šef može uvesti backup.'], 403);
        }
        $data = $request->json()->all();
        if (empty($data) || !isset($data['info'])) {
            return response()->json(['poruka' => 'Neispravan backup fajl.'], 400);
        }
        try {
            DB::beginTransaction();
            $tabele = [
                'korisnici', 'klijenti', 'mere', 'materijali', 'dobavljaci',
                'narudzbine', 'izmene_narudzbine', 'placanja', 'rasporedi',
                'zadaci', 'nabavke', 'potrosnja', 'poruke', 'isplate'
            ];
            $rezultati = [];
            foreach ($tabele as $tabela) {
                if (!empty($data[$tabela])) {
                    $uvezeno = 0;
                    foreach ($data[$tabela] as $red) {
                        $red = (array) $red;
                        try {
                            DB::table($tabela)->insertOrIgnore($red);
                            $uvezeno++;
                        } catch (\Exception $e) {
                        }
                    }
                    $rezultati[$tabela] = $uvezeno;
                }
            }
            DB::commit();
            return response()->json([
                'poruka' => 'Backup uspešno uvezen!',
                'uvezeno' => $rezultati
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['poruka' => 'Greška pri uvozu: ' . $e->getMessage()], 500);
        }
    }
}
