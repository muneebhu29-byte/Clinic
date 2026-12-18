<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorPayout extends Model
{
    protected $guarded = [];

    protected $casts = ['from_date' => 'date', 'to_date' => 'date'];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function paidBy()
    {
        return $this->belongsTo(User::class, 'paid_by');
    }
}