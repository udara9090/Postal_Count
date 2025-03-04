<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyDelivered extends Model
{
    use HasFactory;
    protected $table = 'daily_delivered_details';
    protected $primaryKey = 'daily_delivered_id';
    protected $fillable = [
        'daily_delivered_id',
        'data_Entry_id',
        'item_id',
        'quantity',
        
    ];

    public function dataEntry()
    {
        return $this->belongsTo(EntrySummary::class, 'data_Entry_id', 'data_Entry_id');
    }

    public function items()
    {
        return $this->belongsTo(Items::class, 'item_id','itemid');
    }
}
