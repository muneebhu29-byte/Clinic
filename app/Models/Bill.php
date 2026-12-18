<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $guarded = [];

    protected $casts = ['cancelled_at' => 'datetime'];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function items()
    {
        return $this->hasMany(BillItem::class);
    }

    public function reports()
    {
        return $this->hasMany(LabReport::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}