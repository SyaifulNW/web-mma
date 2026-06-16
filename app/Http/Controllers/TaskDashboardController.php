<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Materi;
use App\Models\Task;
use App\Models\Sprint;
use Illuminate\Support\Facades\Auth;

class TaskDashboardController extends Controller
{
public function index()
{
    $selectedTaskIds = Sprint::where('created_by', Auth::id())
                             ->pluck('task_id')
                             ->toArray();

    $materi = Materi::whereNull('created_by')
                    ->orWhere('created_by', Auth::id())
                    ->with(['tasks.inisiatifs']) // pastikan relasi ini ada di model Task
                    ->get();

    // Tandai task yang sudah dipilih user
    // foreach ($materi as $m) {
    //     foreach ($m->tasks as $t) {
    //         $t->sudah_dipilih = in_array($t->id, $selectedTaskIds);
    //     }
    // }

    return view('task.index', compact('materi'));
}

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:50',
            'nama' => 'required|string|max:255',
            'tasks' => 'array',
            'tasks.*' => 'nullable|string|max:255',
        ]);

        // Simpan Materi baru
        $materi = Materi::create([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'created_by' => Auth::id(),
        ]);

        // Simpan Task yang ditambahkan manual
        if ($request->has('tasks')) {
            foreach ($request->tasks as $judul) {
                if (!empty($judul)) {
                    Task::create([
                        'materi_id' => $materi->id,
                        'judul' => $judul,
                        'created_by' => Auth::id(),
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Materi & Task berhasil ditambahkan!');
    }
}
