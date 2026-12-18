<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabReport extends Model
{
    protected $guarded = [];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function bill()
    {
        return $this->belongsTo(Bill::class);
    }

    public function writer()
    {
        return $this->belongsTo(User::class, 'written_by');
    }
}