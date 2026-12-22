<?php

namespace Modules\Authorization\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

final class Permission extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'name', 'description'];

    protected static function booted(): void
    {
        static::creating(function (self $permission): void {
            $permission->id ??= (string) Str::uuid();
        });
    }
}
