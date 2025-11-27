<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BridgeLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_name',
        'method',
        'url',
        'request_data',
        'status_code',
        'response',
    ];
}
