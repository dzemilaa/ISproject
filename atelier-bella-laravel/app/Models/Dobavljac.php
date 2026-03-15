<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Dobavljac extends Model
{
    protected $table = 'dobavljaci';
    protected $primaryKey = 'dobavljacid';
    public $timestamps = false;
    protected $fillable = ['naziv', 'telefon', 'email'];
}