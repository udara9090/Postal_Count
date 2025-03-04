<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Locations extends Model
{
    use HasFactory;
    protected $fillable = [
        'location_name',
        'postal_code',
        'shortcode',
        'location_type',
        'class',
        'email',
        'contact_number',
        'fax_number',
        'divsuprtnd_id',
        'control_office_id',
        'geo_location',
    ];
}
