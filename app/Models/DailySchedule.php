<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailySchedule extends Model
{
    use HasFactory;

    protected $table = 'daily_schedule'; // Specify the table name
    protected $primaryKey = 'daily_schedule_id'; // ✅ Specify correct primary key
    protected $fillable = ['Date','Month']; // Specify the columns that can be filled
}



