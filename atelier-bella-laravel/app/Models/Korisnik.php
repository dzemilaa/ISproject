<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Korisnik extends Model
{
    protected $table = 'korisnici';
    protected $primaryKey = 'korisnikid';
    public $timestamps = false;
    protected $fillable = ['ime', 'prezime', 'uloga', 'korisnickoime', 'lozinka'];
    protected $hidden = ['lozinka'];
}