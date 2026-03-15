<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Nabavka extends Model
{
    protected $table = 'nabavke';
    protected $primaryKey = 'nabavkaid';
    public $timestamps = false;
    protected $fillable = ['materijalid', 'dobavljacid', 'kolicina', 'cena', 'datumnabavke'];

    public function materijal()
    {
        return $this->belongsTo(Materijal::class, 'materijalid', 'materijalid');
    }

    public function dobavljac()
    {
        return $this->belongsTo(Dobavljac::class, 'dobavljacid', 'dobavljacid');
    }
}