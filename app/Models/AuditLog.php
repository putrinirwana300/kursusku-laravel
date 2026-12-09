<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user',
        'role',
        'action',
        'module',
        'record_id',
        'description',
        'ip_address',
    ];
}