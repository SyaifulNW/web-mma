<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mentee;
use App\Models\Sprint;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
          $coachId = Auth::id();

        // 1. Ambil semua mentee milik coach
        $mentees = Mentee::where('created_by', $coachId)->get();

        // 2. Statistik sprint milik coach
        $personal = [
            'totalMentee' => $mentees->count(),
            'aktif'       => Sprint::where('created_by', $coachId)->where('status', 'progress')->count(),
            'selesai'     => Sprint::where('created_by', $coachId)->where('status', 'selesai')->count(),
            'overdue'     => Sprint::where('created_by', $coachId)->where('status', 'overdue')->count(),
        ];

        // 3. Ambil sprint untuk Gantt Chart
        $sprints = Sprint::where('created_by', $coachId)
            ->with(['task', 'inisiatif']) // kalau kamu butuh nama task/inisiatif
            ->get()
            ->map(function ($sprint) {
                $startRaw = $sprint->mulai ?? null;
                $endRaw   = $sprint->selesai ?? null;

                $start = $startRaw ? Carbon::parse($startRaw)->format('Y-m-d') : Carbon::now()->format('Y-m-d');
                $end   = $endRaw   ? Carbon::parse($endRaw)->format('Y-m-d') : Carbon::now()->addDays(3)->format('Y-m-d');

                $progress = (int) ($sprint->progress ?? (
                    $sprint->status === 'selesai' ? 100 : ($sprint->status === 'progress' ? 50 : 0)
                ));

                return [
                    'id'          => 'S' . $sprint->id,
                    'name'        => $sprint->judul 
                                      ?? optional($sprint->task)->judul 
                                      ?? optional($sprint->inisiatif)->judul 
                                      ?? 'Sprint #' . $sprint->id,
                    'start'       => $start,
                    'end'         => $end,
                    'progress'    => $progress,
                    'dependencies' => $sprint->dependencies ?? '',
                ];
            })
            ->values();
        return view('home');
    }
}
