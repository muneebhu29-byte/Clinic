<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Camp extends Model
{
    protected $guarded = [];

    protected $casts = ['camp_date' => 'date'];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}