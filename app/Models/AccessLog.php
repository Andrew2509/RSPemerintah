<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccessLog extends Model
{
    protected $fillable = [
        'user_id',
        'method',
        'path',
        'route_name',
        'ip_address',
        'user_agent',
        'status_code',
        'payload',
        'log_type',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
