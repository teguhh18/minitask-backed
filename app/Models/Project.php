<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'projects';

    protected $guarded = ['id'];

    public function task()
    {
        return $this->hasMany(Task::class, 'project_id');
    }
}
