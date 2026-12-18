<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $guarded = [];

    protected $casts = ['expiry_date' => 'date'];

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}