<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlyAccepted extends Model
{
    use HasFactory;
    protected $table = 'monthly_accepted_details';
    protected $primaryKey = 'monthly_accepted_id';
    protected $fillable = [
        'monthly_accepted_id',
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


