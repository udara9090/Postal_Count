<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Divsuprtnds extends Model
{
    use HasFactory;
    protected $fillable = [
        'divsuprtnd_id',
        'divsuprtnd_name',
        'dpmg_id',
        'regact_id',
        
    ];

    public function dataEntry()
    {
        return $this->belongsTo(EntrySummary::class, 'divsuprtnd_id', 'divsuprtnd_id');
    }

    public function locations()
{
    return $this->hasMany(Locations::class, 'divsup_id', 'divsuprtnd_id');
}
}
