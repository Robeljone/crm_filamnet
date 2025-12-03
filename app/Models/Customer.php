<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\City;
class Customer extends Model
{

    protected $fillable = [
        'Name',
        'Email',
        'Phone',
        'City',
        'Specific_area',
        'Status'
    ];

    public function city_da()
    {
        return $this->hasOne(City::class,'id','City');
    }
}
