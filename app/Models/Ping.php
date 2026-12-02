<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ping extends Model
{
    protected $table = 'pings';

    protected $fillable = ['when_at', 'text', 'done', 'repeat'];

    protected $casts = ['when_at' => 'datetime', 'done' => 'boolean'];
}
