<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreProfile extends Model
{
    protected $fillable = ['name', 'tagline', 'description', 'address', 'opening_hours', 'logo'];
}
