<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'vet_uuid',
        'user_uuid',
        'pet_uuid',
        'date',
        'time',
        'schedule_type'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->uuid = (string) Str::uuid();
        });
    }

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_uuid', 'uuid');
    }
}