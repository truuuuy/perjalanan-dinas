<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TravelRequest extends Model
{
    protected $fillable = [
        'user_id',
        'purpose',
        'departure_date',
        'return_date',
        'origin_city_id',
        'destination_city_id',
        'duration',
        'distance_km',
        'daily_allowance',
        'total_allowance',
        'status',
        'approved_by',
        'approved_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'departure_date' => 'date',
        'return_date'    => 'date',
        'approved_at'    => 'datetime',
    ];

    // Relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function originCity()
    {
        return $this->belongsTo(City::class, 'origin_city_id');
    }

    public function destinationCity()
    {
        return $this->belongsTo(City::class, 'destination_city_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}