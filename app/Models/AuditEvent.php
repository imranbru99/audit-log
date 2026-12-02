<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditEvent extends Model
{
    protected $table = 'audit_events';

    protected $fillable = ['actor', 'what', 'at', 'change'];

    protected $casts = ['at' => 'datetime'];
}
