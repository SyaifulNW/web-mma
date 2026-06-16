<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
    'name',
    'email',
    'password',
    'omset',
    'level',
    'wa',
    'jenisbisnis',
    'provinsi_id',
    'provinsi_nama',
    'kota_id',
    'kota_nama'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

     public function tasks()
    {
        return $this->hasMany(Task::class, 'user_id'); // pastikan foreign key user_id sesuai
    }
    
    public function sprints()
{
    return $this->hasMany(Sprint::class, 'created_by'); 
    // pakai 'created_by' karena kamu bilang Sprint disimpan pakai kolom created_by, bukan mentee_id
}
}
