<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;




class Sprint extends Model
{
    use HasFactory;
    use SoftDeletes;

  protected $fillable = [
        'task_id',
        'inisiatif_id',
           'sprint_number',
               'is_archived',
        'mulai',
        'selesai',
        'status',
         'created_by'
    ];

    // Relasi ke Task
  
    
        public function mentee()
{
    return $this->belongsTo(Mentee::class, 'created_by', 'id');
}
    
    public function task()
{
    return $this->belongsTo(Task::class, 'task_id');
}


public function inisiatif()
{
    return $this->belongsTo(Inisiatif::class, 'inisiatif_id');
}

    public function creator()
{
    return $this->belongsTo(User::class, 'created_by');
}

public function user()
{
    return $this->belongsTo(User::class, 'created_by');
}



}
