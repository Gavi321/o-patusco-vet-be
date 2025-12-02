<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Appointment extends Model
{
    use HasUuids;

    protected $table = 'appointments';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'person_name',
        'email',
        'animal_name',
        'animal_type',
        'animal_age',
        'symptoms',
        'date',
        'period',
        'vet_id',
    ];

    /**
     * Appointment belongs to a vet (user) referenced by vet_id.
     */
    public function vet()
    {
        return $this->belongsTo(User::class, 'vet_id');
    }

    public function scopeForVet($query, $vetId)
    {
        if (empty($vetId)) {
            return $query;
        }

        return $query->where('vet_id', $vetId);
    }

    public function scopeAnimalType($query, $types)
    {
        if (empty($types)) {
            return $query;
        }

        if (is_array($types)) {
            return $query->whereIn('animal_type', $types);
        }

        return $query->where('animal_type', $types);
    }

    public function scopeDateBetween($query, $dateRange)
    {
        if (empty($dateRange)) {
            return $query;
        }

        if (is_array($dateRange) && count($dateRange) === 2) {
            return $query->whereBetween('date', [$dateRange[0], $dateRange[1]]);
        }

        return $query;
    }
}
