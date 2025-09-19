<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    protected $guarded = [];

    public function services()
    {
        return $this->hasMany(Service::class, 'category_id', 'id')
            ->where('status', 1);
    }
}
