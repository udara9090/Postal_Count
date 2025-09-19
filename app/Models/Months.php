<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Months extends Model
{
    use HasFactory;
    protected $table = 'months';
    protected $primaryKey = 'month_id';
    protected $fillable = [
        'month_name'
    ];
}
