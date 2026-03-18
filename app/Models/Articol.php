<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Articol extends Model
{
    protected $table = 'articols';
    
    protected $fillable = [
        'titlu',
        'continut'
    ];
    
    public $timestamps = true;
}