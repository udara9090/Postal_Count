<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Items extends Model
{
    protected $table = 'items';
    protected $primaryKey = 'itemid';
    protected $fillable = ['item_name','user_id','user_name','location_id'];
    use HasFactory;

    public function entries()
    {
        return $this->hasMany(EntrySummary::class, 'item_id');
    }
}
