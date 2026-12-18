<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $guarded = [];

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }

    public function labReports()
    {
        return $this->hasMany(LabReport::class);
    }

    public function getMrNoAttribute(): string
    {
        return 'MR-' . str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }
}