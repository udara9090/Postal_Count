<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RevenueItems extends Model
{
    use HasFactory;
    protected $table = 'revenue_items';
    protected $primaryKey = 'rItem_id';
    protected $fillable = [
        'itemNo',
        'item_Name',
        'object_code',
        'sub_object_code',
        'percentage',
        'fixAmount',
        'qty_needed',
        'value_needed',
        'percentage_needed',
        'fixAmount_needed',
        'subTotal_needed',
        'optional'
        ];

        public function revenueDetails()
        {
            return $this->hasMany(RevenueDetails::class, 'rItem_id', 'rItem_id');
        }

        
}
