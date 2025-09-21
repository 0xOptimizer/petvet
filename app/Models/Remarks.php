<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Remarks extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'remarks';
    protected $fillable = ['uuid', 'remark_for', 'remark_for_uuid', 'remarks', 'created_by', 'updated_by'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->uuid = Str::uuid();
        });
    }
}