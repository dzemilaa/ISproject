<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Raspored extends Model
{
    protected $table = 'rasporedi';
    protected $primaryKey = 'rasporedid';
    public $timestamps = false;
    protected $fillable = ['narudzbinaid', 'datumprobe', 'datumizrade', 'datumisporuke'];
}