<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Activity;
use App\Models\TaskQuestions;
class Tasks extends Model
{
    protected $table = 'task_forms';

    protected $fillable = [
     'task_id',
     'name',
     'status'
    ];

    public function task_name()
    {
        return $this->hasOne(Activity::class,'id','task_id');
    }
    public function questions()
{
    return $this->hasMany(TaskQuestion::class,'id','form_id');
}

}
