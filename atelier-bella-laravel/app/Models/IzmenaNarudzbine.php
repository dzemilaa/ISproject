<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class IzmenaNarudzbine extends Model
{
    protected $table = 'izmene_narudzbine';
    protected $primaryKey = 'izmenaid';
    public $timestamps = false;
    protected $fillable = ['narudzbinaid', 'opisizmene', 'datumizmene'];
}