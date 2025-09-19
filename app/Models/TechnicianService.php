<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TechnicianService extends Model
{
    protected $guarded = [];

    public function services()
    {
        return $this->belongsToMany(Service::class, 'technician_service');
    }
}
