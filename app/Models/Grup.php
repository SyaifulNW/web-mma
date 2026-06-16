<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grup extends Model
{
    use HasFactory;
    
    protected $fillable = ['nama_grup', 'deskripsi','created_by'];

    public function mentees()
{
    return $this->belongsToMany(Mentee::class, 'grup_mentee', 'grup_id', 'mentee_id')
                ->withTimestamps();
}

}
