<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'store_name',
        'store_whatsapp',
        'store_address',
        'weekday_hours',
        'sunday_hours',
        'holiday_note',
        'message_template',
    ];
}
