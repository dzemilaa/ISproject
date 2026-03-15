<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Zadatak extends Model
{
    protected $table = 'zadaci';
    protected $primaryKey = 'zadatakid';
    public $timestamps = false;
    protected $fillable = ['narudzbinaid', 'opiszadatka', 'rok', 'status'];
}