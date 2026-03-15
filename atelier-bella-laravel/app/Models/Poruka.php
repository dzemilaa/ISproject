<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Poruka extends Model
{
    protected $table = 'poruke';
    protected $primaryKey = 'porukaid';
    public $timestamps = false;
    protected $fillable = ['klijentid', 'korisnikid', 'sadrzaj', 'datumslanja', 'tipporuke', 'status'];
}