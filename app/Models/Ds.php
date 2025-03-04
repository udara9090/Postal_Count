<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ds extends Model
{
    use HasFactory;
    protected $table = 'divsuprtnds';
    protected $fillable = [
        'div_suprtnd_id',
        'div_suprtnd_name',
        
    ];
}
