<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Materijal extends Model
{
    protected $table = 'materijali';
    protected $primaryKey = 'materijalid';
    public $timestamps = false;
    protected $fillable = ['naziv', 'tip', 'jedinicamere', 'cenapojedinici', 'trenutnakolicina', 'minimalnakolicina'];
    public function potrosnje()
    {
        return $this->hasMany(Potrosnja::class, 'materijalid', 'materijalid');
    }
}