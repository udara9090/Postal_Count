<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RevenueDataEntered extends Model
{
    use HasFactory;
    protected $table = 'revenue_data_entered';
    protected $primaryKey = 'revenueEntry_id';
    protected $fillable = [
        'location_Id',
        'month',
        'userId',
        'status'
    ];

    public function revenueDetails()
    {
        return $this->hasMany(RevenueDetails::class, 'revenueEntry_id', 'revenueEntry_id');
        
    }
    public function location()
    {
        return $this->belongsTo(Locations::class, 'location_Id', 'location_id');
    }
}
