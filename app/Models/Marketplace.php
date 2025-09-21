<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str; // Import the Str class for UUID generation

class Marketplace extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'marketplace';

    /**
     * The "booted" method of the model.
     * This will automatically generate a UUID when a new entry is created.
     *
     * @return void
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (! $model->uuid) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_uuid',
        'pet_uuid',
        'price',
        'is_a_stud',
        'stud_terms',
        'contact_number',
        'email',
        'address',
        'expires_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'is_a_stud' => 'boolean',
        'expires_at' => 'datetime',
    ];

    /**
     * Get the route key for the model.
     * This tells Laravel to use the 'uuid' column for route model binding.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return 'uuid';
    }

    /**
     * Get the user that owns the marketplace listing.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_uuid', 'uuid');
    }

    /**
     * Get the pet associated with the marketplace listing.
     */
    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_uuid', 'uuid');
    }
}