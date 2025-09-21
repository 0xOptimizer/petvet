<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ScheduleTimetable extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'vet_uuid',
        'date',
        'start_time',
        'end_time'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->uuid = (string) Str::uuid();
        });
    }
}