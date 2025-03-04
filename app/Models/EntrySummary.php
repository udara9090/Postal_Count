<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EntrySummary extends Model
{
    use HasFactory;
    protected $table = 'data_entry_summary';
    protected $primaryKey = 'data_Entry_id';
    protected $fillable = [
        'daily_Date_id',
        'location_id',
        'user_id',
        'data_entry_location_id',
        'status',
        'divsuprtnd_id',
        'dpmg_id',
        'updated_by',
        'deleted_by'
        
    ];

    // Relationship with daily accepted details
    public function dailyAccepted()
    {
        return $this->hasMany(DailyAccepted::class, 'data_Entry_id', 'data_Entry_id');
    }

    // Relationship with daily delivered details
    public function dailyDelivered()
    {
        return $this->hasMany(DailyDelivered::class, 'data_Entry_id', 'data_Entry_id');
    }

    // Relationship with monthly accepted details
    public function monthlyAccepted()
    {
        return $this->hasMany(MonthlyAccepted::class, 'data_Entry_id', 'data_Entry_id');
    }

    // Relationship with monthly delivered details
    public function monthlyDelivered()
    {
        return $this->hasMany(MonthlyDelivered::class, 'data_Entry_id', 'data_Entry_id');
    }
}
