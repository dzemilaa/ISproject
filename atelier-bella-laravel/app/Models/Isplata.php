<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Isplata extends Model
{
    protected $table = 'isplate';
    protected $primaryKey = 'isplata_id';
    protected $fillable = ['id_radnika', 'ime', 'iznos', 'mesec'];
}
