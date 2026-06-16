<?php
// app/Models/Task.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Task extends Model
{
    protected $table = 'tasks';
    protected $fillable = ['materi_id', 'nama', 'created_by'];

    public function materi()
    {
        return $this->belongsTo(Materi::class, 'materi_id');
    }
    
     public function mentee()
    {
        return $this->belongsTo(Mentee::class, 'mentee_id');
    }


    public function inisiatifs()
    {
        return $this->hasMany(Inisiatif::class, 'task_id');
    }

    public function sprints()
    {
        return $this->hasMany(Sprint::class);
    }
    public function task()
{
    return $this->belongsTo(Task::class, 'task_id');
}

};


?>