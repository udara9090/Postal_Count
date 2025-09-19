<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Locations extends Model
{
    use HasFactory;
    protected $table = 'locations';
    protected $primaryKey = 'location_id';
    protected $fillable = [
        'name',
        'postal_code',
        'shortcode',
        'location_type',
        'class',
        'email',
        'contact_number',
        'fax_number',
        'divsup_id',
        'control_postoffice_id',
        'geo_location'
    ];

    public function revenueDataEntered()
    {
        
        return $this->hasMany(RevenueDataEntered::class, 'location_id', 'location_Id');
    }

    

    public function controlOffice()
{
    return $this->belongsTo(Locations::class, 'control_postoffice_id', 'location_id');
}
    
}
