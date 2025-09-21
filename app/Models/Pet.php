<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Pet extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'user_uuid',
        'name',
        'type',
        'breed',
        'gender',
        'age',
        'weight',
        'consultation_reason',
        'consultation_food',
        'consultation_medications'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->uuid = (string) Str::uuid();
        });
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'pet_uuid', 'uuid');
    }
}