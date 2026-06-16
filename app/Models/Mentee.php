<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Grup;
use App\Models\Task;
use App\Models\Sprint;

class Mentee extends Model
{
    use HasFactory;

    protected $table = 'mentees';
    protected $fillable = [
        'user_id',
        'nama',
        'level',
        'keterangan', // tambahkan kalau ada
        'wa',
        'provinsi_id',
        'provinsi_nama',
        'kota_id',
        'kota_nama',
        'grup_id',
        'created_by',
    ];

    // relasi ke user (pemilik akun mentee)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // relasi ke user yang membuat/coach
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // relasi ke grup

public function grups()
{
    return $this->belongsToMany(Grup::class, 'grup_mentee', 'mentee_id', 'grup_id')
                ->withTimestamps();
}

    /**
     * RELASI TASK (pilihan 1 — paling umum)
     * Asumsi: ada table `tasks` yang punya kolom `mentee_id` (fk ke mentees.id).
     * Dengan ini, di controller/view bisa memanggil $mentee->tasks.
     */
    public function tasks()
    {
        return $this->hasMany(Task::class, 'mentee_id', 'id');
    }

    /**
     * RELASI SPRINT (opsional)
     * Jika sprint terkait langsung ke mentee melalui kolom `mentee_id`, pakai:
     */
    public function sprints()
    {
        return $this->hasMany(Sprint::class, 'mentee_id', 'id');
    }

    /*
     * HAPUS/MODIFIKASI: di model lama ada method "mentee()" yang aneh:
     * public function mentee() { return $this->belongsTo(Mentee::class, 'created_by', 'id'); }
     * Biasanya ini salah — jika memang tidak diperlukan, hapus saja method itu.
     */
}
