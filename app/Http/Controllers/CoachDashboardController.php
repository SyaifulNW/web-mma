<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mentee;
use App\Models\Sprint;
use App\Models\Grup;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CoachDashboardController extends Controller
{
public function index()
{
    $coachId = Auth::id();

    // 🧩 Ambil semua mentee milik coach
    $mentees = Mentee::where('created_by', $coachId)->get();

    // 🔹 Ambil semua sprint milik coach
    $allSprints = Sprint::where('created_by', $coachId)->get();

    // 🧮 Statistik sprint
    $aktif = $allSprints->whereNotIn('status', ['selesai', 'done', 'Done'])
                        ->whereNotNull('mulai')
                        ->whereNotNull('selesai')
                        ->count();

    $selesai = $allSprints->whereIn('status', ['selesai', 'done', 'Done'])->count();

    $overdue = $allSprints->where('selesai', '<', now())
                          ->whereNotIn('status', ['selesai', 'done', 'Done'])
                          ->count();

    // 🔹 Hitung total grup
    $totalGrup = Grup::where('created_by', $coachId)->count();

    $personal = [
        'totalMentee' => $mentees->count(),
        'totalGrup'   => $totalGrup,
        'aktif'       => $aktif,
        'selesai'     => $selesai,
        'overdue'     => $overdue,
    ];

    // 🗓 Ambil sprint valid untuk Gantt Chart
    $sprints = Sprint::where('created_by', $coachId)
        ->whereNotNull('mulai')
        ->whereNotNull('selesai')
        ->where('mulai', '!=', '')
        ->where('selesai', '!=', '')
        ->where('mulai', '!=', '0000-00-00')
        ->where('selesai', '!=', '0000-00-00')
        ->with(['task', 'inisiatif'])
        ->get()
        ->map(function ($sprint) {
            $mulai   = Carbon::parse($sprint->mulai)->format('Y-m-d');
            $selesai = Carbon::parse($sprint->selesai)->format('Y-m-d');

            $progress = (int) ($sprint->progress ?? (
                in_array(strtolower($sprint->status), ['selesai', 'done']) ? 100 :
                (strtolower($sprint->status) === 'progress' ? 50 : 0)
            ));

            return [
                'id'        => $sprint->id,
                'inisiatif' => $sprint->inisiatif->judul 
                                ?? optional($sprint->task)->judul 
                                ?? ('Sprint #' . $sprint->id),
                'mulai'     => $mulai,
                'selesai'   => $selesai,
                'progress'  => $progress,
                'status'    => $sprint->status,
            ];
        })->values();

    // 🔹 Sprint terakhir (untuk menentukan nomor sprint berikutnya)
    $lastSprint = $allSprints->sortByDesc('sprint_number')->first();
    $sprintNumber = $lastSprint ? $lastSprint->sprint_number + 1 : 1;

    // 🔸 Cek apakah ada sprint aktif (belum diarsipkan)
    $hasActiveSprint = $allSprints->where('is_archived', 'no')->isNotEmpty();

    // 🔸 Cek apakah ada sprint yang diarsipkan
    $hasArchivedSprint = $allSprints->where('is_archived', 'yes')->isNotEmpty();

    // 🔸 Tentukan sprint berikutnya
    $nextSprintNumber = $sprintNumber; // bisa dipakai langsung di blade
    
$personal['totalSprint'] = \App\Models\Sprint::where('created_by', auth()->id())
    ->distinct('sprint_number')
    ->count('sprint_number');




    return view('dashboard.coach', compact(
        'mentees',
        'personal',
        'sprints',
        'sprintNumber',
        'hasActiveSprint',
        'hasArchivedSprint',
        'nextSprintNumber'
        
    ));
}


}
