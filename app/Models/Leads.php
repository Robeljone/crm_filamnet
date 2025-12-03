<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\City;

class Leads extends Model
{
    protected $table = 'leads';

    protected $fillable = [
        'Name',
        'Email',
        'Phone',
        'City',
        'Specific_area',
        'Stage',
        'remarks',
        'Status'
    ];

    public function city_da()
    {
        return $this->hasOne(City::class,'id','City');
    }
}
