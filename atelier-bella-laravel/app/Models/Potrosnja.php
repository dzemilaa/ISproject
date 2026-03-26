<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Potrosnja extends Model
{
    use HasFactory;
    protected $table = 'potrosnja';
    protected $primaryKey = 'potrosnjaid';
    public $timestamps = false; 
    protected $fillable = [
        'narudzbinaid',
        'materijalid',
        'kolicina'
    ];
    public function narudzbina()
    {
        return $this->belongsTo(Narudzbina::class, 'narudzbinaid', 'narudzbinaid');
    }
    public function materijal()
    {
        return $this->belongsTo(Materijal::class, 'materijalid', 'materijalid');
    }
}
