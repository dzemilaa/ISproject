<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Narudzbina extends Model
{
    protected $table = 'narudzbine';
    protected $primaryKey = 'narudzbinaid';
    public $timestamps = false;
    protected $fillable = ['klijentid', 'korisnikid', 'tipodece', 'datumkreiranja', 'rokprobe', 'rokizrade', 'rokisporuke', 'status', 'napomene', 'cena'];
    public function izmene()
    {
        return $this->hasMany(IzmenaNarudzbine::class, 'narudzbinaid', 'narudzbinaid');
    }
    public function klijent()
    {
        return $this->belongsTo(Klijent::class, 'klijentid', 'klijentid');
    }
    public function potrosnje()
    {
        return $this->hasMany(Potrosnja::class, 'narudzbinaid', 'narudzbinaid')->with('materijal');
    }
}