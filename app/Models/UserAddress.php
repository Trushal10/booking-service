<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    const HOME = 'Home';

    const WORK = 'Work';

    const TYPES = [
        self::HOME => 'home',
        self::WORK => 'work',
    ];

    protected $guarded = [];
}
