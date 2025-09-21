<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Appointments extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'appointments';
    protected $fillable = [
        'uuid', 'pet_name', 'iagd_number', 'pet_species', 'pet_breed', 'pet_gender',
        'pet_age', 'pet_weight', 'reason_for_consultation', 'feeding_habits', 
        'current_medications', 'owner_name', 'owner_contact_number', 'owner_email',
        'attached_files', 'created_by', 'updated_by'
    ];

    protected $casts = [
        'attached_files' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->uuid = Str::uuid();
        });
    }
}