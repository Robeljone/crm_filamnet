<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Tasks;
class TaskQuestion extends Model
{
    protected $table = '';

    protected $fillable = [
      'form_id',
      'name',
      'type',
      'options'
    ];

public function task()
{
    return $this->belongsTo(Tasks::class,'id','form_id');
}


}
