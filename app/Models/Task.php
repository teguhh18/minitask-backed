<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'tasks';

    // protected $fillable = [
    //     'kategori_id',
    //     'user_id',
    //     'judul',
    //     'deskripsi',
    //     'status',
    //     'pesan_tanggapan',
    //     'foto',
    // ];

    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }
}
