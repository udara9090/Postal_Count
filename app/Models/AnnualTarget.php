<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnualTarget extends Model
{
    use HasFactory;
    protected $fillable = [
        'post_office_id',
        'year',
        'target_value'
    ];

    public function location()
{
    return $this->belongsTo(Locations::class, 'post_office_id', 'location_id');
}

}