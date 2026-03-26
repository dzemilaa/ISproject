<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PrilogNarudzbine extends Model
{
    protected $table = 'prilozi_narudzbine';
    protected $primaryKey = 'prilogid';
    public $timestamps = false;
    protected $fillable = ['narudzbinaid', 'tip', 'faza', 'putanja_slike', 'napomena', 'datum_kreiranja'];
    protected $casts = [
        'narudzbinaid' => 'integer',
    ];
}
