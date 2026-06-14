<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WafLog extends Model
{
    protected $table = 'waf_logs';

    public $timestamps = false;

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected $fillable = [
        'ip_address',
        'method',
        'full_url',
        'uri',
        'query_string',
        'user_agent',
        'attack_type',
        'attack_pattern',
        'payload',
        'location',
        'severity',
        'action_taken',
        'user_id',
        'created_at',
    ];
}
