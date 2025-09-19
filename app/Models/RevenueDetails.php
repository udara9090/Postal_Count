<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RevenueDetails extends Model
{
    use HasFactory;
    protected $table = 'revenue_details';
    protected $primaryKey = 'revenueDetails_id';
    protected $fillable=[
        'revenueEntry_id',
        'rItem_id',
        'Bill_Value',
        'Qty',
        'Revenue'
    ];

    public function revenueEntry()
    {
        return $this->belongsTo(RevenueDataEntered::class, 'revenueEntry_id', 'revenueEntry_id');
    }

    public function revenueItem()
    {
        return $this->belongsTo(RevenueItems::class, 'rItem_id', 'rItem_id');
    }
    
}
