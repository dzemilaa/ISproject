<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Placanje extends Model
{
    protected $table = 'placanja';
    protected $primaryKey = 'placanjeid';
    public $timestamps = false;
    protected $fillable = ['narudzbinaid', 'iznos', 'tipplacanja', 'datumplacanja', 'status'];
}