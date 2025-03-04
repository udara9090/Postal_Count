<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DPMG extends Model
{
    use HasFactory;
    protected $table = 'dpmgs';
    protected $fillable = [
        'dpmg_id',
        'dpmg_name',
        
    ];
}
