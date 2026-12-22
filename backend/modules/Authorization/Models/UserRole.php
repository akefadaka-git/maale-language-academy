<?php

namespace Modules\Authorization\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

final class UserRole extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['user_id', 'role_id', 'assigned_by', 'assigned_at', 'revoked_at'];

    protected static function booted(): void
    {
        static::creating(function (self $assignment): void {
            $assignment->id ??= (string) Str::uuid();
            $assignment->assigned_at ??= now();
        });
    }
}
