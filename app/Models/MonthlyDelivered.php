<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlyDelivered extends Model
{
    use HasFactory;
    protected $table = 'monthly_delivered_details';
    protected $primaryKey = 'monthly_delivered_id';
    protected $fillable = [
        'monthly_delivered_id',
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

