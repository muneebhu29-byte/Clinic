<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $guarded = [];

    public function schedules()
    {
        return $this->hasMany(DoctorSchedule::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    public function isReady(): bool
    {
        return $this->active && $this->fee !== null && $this->share_value !== null;
    }

    // Camp ho to camp ki fee, warna doctor ki apni fee
    public function feeOn(string $date): ?int
    {
        $camp = Camp::whereDate('camp_date', $date)
            ->where(fn ($q) => $q->where('doctor_id', $this->id)->orWhereNull('doctor_id'))
            ->orderByRaw('doctor_id IS NULL')
            ->latest('id')
            ->first();

        return $camp ? (int) $camp->fee : $this->fee;
    }
}