<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Transactions extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'transactions';
    protected $fillable = [
        'uuid', 'appointment_uuid', 'payment_method', 'account_number',
        'reference_number', 'amount', 'currency', 'payment_proof', 
        'created_by', 'updated_by'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            $model->uuid = Str::uuid();
        });
    }
}