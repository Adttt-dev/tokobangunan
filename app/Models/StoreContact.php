<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreContact extends Model
{
    protected $fillable = ['whatsapp', 'phone', 'email', 'address', 'maps_url', 'instagram', 'facebook'];
}
