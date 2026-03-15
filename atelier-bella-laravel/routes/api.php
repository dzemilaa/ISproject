<?php
// Na sam vrh, prije svih ostalih ruta

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KlijentController;
use App\Http\Controllers\Api\KorisnikController;
use App\Http\Controllers\Api\NarudzbinaController;
use App\Http\Controllers\Api\MaterijalController;
use App\Http\Controllers\Api\DobavljacController;
use App\Http\Controllers\Api\RasporedController;
use App\Http\Controllers\Api\ZadatakController;
use App\Http\Controllers\Api\PlacanjeController;
use App\Http\Controllers\Api\PorukaController;
use App\Http\Controllers\Api\FinansijeController;
use Illuminate\Support\Facades\Route;

Route::options('/{any}', function() {
    return response('', 200);
})->where('any', '.*');

// Auth
Route::post('/auth/login', [AuthController::class, 'login']);

// Klijenti + Mere
Route::get('/klijent',               [KlijentController::class, 'index']);
Route::get('/klijent/{id}',          [KlijentController::class, 'show']);
Route::post('/klijent',              [KlijentController::class, 'store']);
Route::put('/klijent/{id}',          [KlijentController::class, 'update']);
Route::delete('/klijent/{id}',       [KlijentController::class, 'destroy']);
Route::get('/klijent/{id}/mere',     [KlijentController::class, 'getMere']);
Route::post('/klijent/{id}/mere',    [KlijentController::class, 'addMere']);

// Korisnici (zaposleni)
Route::get('/korisnik',              [KorisnikController::class, 'index']);
Route::get('/korisnik/{id}',         [KorisnikController::class, 'show']);
Route::post('/korisnik',             [KorisnikController::class, 'store']);
Route::put('/korisnik/{id}',         [KorisnikController::class, 'update']);
Route::delete('/korisnik/{id}',      [KorisnikController::class, 'destroy']);

// Narudžbine + Izmene
Route::get('/narudzbina',                    [NarudzbinaController::class, 'index']);
Route::get('/narudzbina/{id}',               [NarudzbinaController::class, 'show']);
Route::post('/narudzbina',                   [NarudzbinaController::class, 'store']);
Route::put('/narudzbina/{id}',               [NarudzbinaController::class, 'update']);
Route::delete('/narudzbina/{id}',            [NarudzbinaController::class, 'destroy']);
Route::get('/narudzbina/{id}/izmene',        [NarudzbinaController::class, 'getIzmene']);
Route::post('/narudzbina/{id}/izmene',       [NarudzbinaController::class, 'addIzmena']);

// Materijali
Route::get('/materijal',             [MaterijalController::class, 'index']);
Route::get('/materijal/{id}',        [MaterijalController::class, 'show']);
Route::post('/materijal',            [MaterijalController::class, 'store']);
Route::put('/materijal/{id}',        [MaterijalController::class, 'update']);
Route::delete('/materijal/{id}',     [MaterijalController::class, 'destroy']);

// Dobavljači + Nabavke
Route::get('/dobavljac',             [DobavljacController::class, 'index']);
Route::post('/dobavljac',            [DobavljacController::class, 'store']);
Route::put('/dobavljac/{id}',        [DobavljacController::class, 'update']);
Route::delete('/dobavljac/{id}',     [DobavljacController::class, 'destroy']);
Route::get('/dobavljac/nabavke',     [DobavljacController::class, 'getNabavke']);
Route::post('/dobavljac/nabavke',    [DobavljacController::class, 'addNabavka']);

// Raspored
Route::get('/raspored',              [RasporedController::class, 'index']);
Route::post('/raspored',             [RasporedController::class, 'store']);
Route::delete('/raspored/{id}',      [RasporedController::class, 'destroy']);

// Zadaci
Route::get('/zadatak',               [ZadatakController::class, 'index']);
Route::post('/zadatak',              [ZadatakController::class, 'store']);
Route::put('/zadatak/{id}',          [ZadatakController::class, 'update']);
Route::delete('/zadatak/{id}',       [ZadatakController::class, 'destroy']);

// Plaćanja
Route::get('/placanje',              [PlacanjeController::class, 'index']);
Route::post('/placanje',             [PlacanjeController::class, 'store']);
Route::put('/placanje/{id}',         [PlacanjeController::class, 'update']);

// Poruke
Route::get('/poruka',                [PorukaController::class, 'index']);
Route::post('/poruka',               [PorukaController::class, 'store']);
Route::delete('/poruka/{id}',        [PorukaController::class, 'destroy']);

// Finansije / Dashboard
Route::get('/finansije/dashboard',   [FinansijeController::class, 'dashboard']);
