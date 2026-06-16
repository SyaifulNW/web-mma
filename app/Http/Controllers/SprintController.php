<?php
    
    namespace App\Http\Controllers;
    use App\Models\Task;
    use App\Models\Sprint;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\DB;

    use App\Models\Inisiatif;
    use Illuminate\Support\Facades\Log;
    use Illuminate\Support\Facades\Auth;
    
    class SprintController extends Controller
    {
public function store(Request $request)
{
    if (!Auth::check()) {
        return response()->json([
            'success' => false,
            'message' => 'User belum login!'
        ], 401);
    }

    $request->validate([
        'tasks' => 'required|array|min:1',
    ]);

    $userId = Auth::id();
    $taskIds = $request->input('tasks', []);
    $saved = collect();

    DB::beginTransaction();
    try {
        foreach ($taskIds as $taskId) {
            $task = Task::with('inisiatifs')->find($taskId);
            if (!$task) continue;

            foreach ($task->inisiatifs as $inisiatif) {
                // Cek apakah kombinasi task & inisiatif ini sudah pernah disimpan oleh user
                $exists = Sprint::where('task_id', $task->id)
                    ->where('inisiatif_id', $inisiatif->id)
                    ->where('created_by', $userId)
                    ->exists();

                if ($exists) continue;

                // ⛔ Tidak isi sprint_number (biarkan NULL)
                $sprint = Sprint::create([
                    'task_id'        => $task->id,
                    'inisiatif_id'   => $inisiatif->id,
                    'status'         => 'progress',
                    'sprint_number'  => null, // ❌ Dikosongkan dulu
                    'mulai'          => now(),
                    'selesai'        => null,
                    'is_archived'    => 'no',
                    'created_by'     => $userId,
                ]);

                $sprint->load('task.inisiatifs');
                $saved->push($sprint);
            }
        }

        DB::commit();
    } catch (\Throwable $e) {
        DB::rollBack();
        Log::error('Sprint store error: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Server error',
            'error'   => $e->getMessage()
        ], 500);
    }

    // === Response tanpa sprint_number
    $response = $saved
        ->groupBy(fn($s) => $s->task->id)
        ->map(function ($group) {
            $task = $group->first()->task;
            return [
                'task_id' => $task->id,
                'task_judul' => $task->judul ?? '-',
                'inisiatifs' => $task->inisiatifs
                    ->map(fn($i) => ['id' => $i->id, 'judul' => $i->judul])
                    ->values()
            ];
        })
        ->values();

    return response()->json([
        'success' => true,
        'message' => 'Sprint berhasil disimpan tanpa nomor sprint.',
        'inisiatifs' => $response
    ]);
}


public function archive(Request $request)
{
    if (!Auth::check()) {
        return response()->json([
            'success' => false,
            'message' => 'User belum login!'
        ], 401);
    }

    $userId = Auth::id();

    DB::beginTransaction();
    try {
        // 1️⃣ Ambil sprint_number terakhir user
        $lastNumber = Sprint::where('created_by', $userId)->max('sprint_number');

        // 2️⃣ Cek apakah sprint terakhir sudah diarsipkan
        $isLastArchived = false;
        if ($lastNumber) {
            $isLastArchived = Sprint::where('created_by', $userId)
                ->where('sprint_number', $lastNumber)
                ->where('is_archived', 'yes')
                ->exists();
        }

        // 3️⃣ Ambil jumlah inisiatif aktif di sprint aktif (jika belum diarsipkan)
        $activeCount = 0;
        if ($lastNumber && !$isLastArchived) {
            $activeCount = Sprint::where('created_by', $userId)
                ->where('sprint_number', $lastNumber)
                ->whereNotNull('mulai')
                ->count();
        }

        // 4️⃣ Ambil semua inisiatif baru yang siap (belum punya sprint_number)
        $sprintsToUpdate = Sprint::where('created_by', $userId)
            ->whereNull('sprint_number')
            ->whereNotNull('mulai')
            ->get();

        $newCount = $sprintsToUpdate->count();
        $totalAfterInsert = $activeCount + $newCount;

        // 🛑 5️⃣ Jika sprint terakhir tidak diarsipkan dan total melebihi 20 → skip dan arahkan ke Gantt
        if (!$isLastArchived && $totalAfterInsert > 20) {
            DB::rollBack();
            return response()->json([
                'success' => true,
                'skip_save' => true,
                'sprint_number' => $lastNumber,
                'message' => 'Menuju ke Ganchartt'
            ]);
        }

        // 6️⃣ Tentukan target sprint_number:
        // - jika sprint terakhir sudah diarsipkan → buat sprint_number baru
        // - jika belum diarsipkan dan masih muat → pakai sprint_number aktif
        // - jika tidak ada sprint sama sekali → mulai dari 1
        if ($isLastArchived || !$lastNumber) {
            $targetSprintNumber = $lastNumber ? $lastNumber + 1 : 1;
        } else {
            $targetSprintNumber = $lastNumber;
        }

        // 7️⃣ Update semua inisiatif baru ke sprint_number target
        foreach ($sprintsToUpdate as $sprint) {
            $sprint->update([
                'sprint_number' => $targetSprintNumber,
                'is_archived' => 'no',
            ]);
        }
        
        // 🟡 Hitung ulang hanya inisiatif yang punya tanggal selesai (akan tampil di Gantt)
$ganttCount = Sprint::where('created_by', $userId)
    ->where('sprint_number', $targetSprintNumber)
    ->whereNotNull('selesai')
    ->count();
        
        DB::commit();

        return response()->json([
            'success' => true,
            'sprint_number' => $targetSprintNumber,
       'count' => $ganttCount, // ✅ hanya yang tampil di gantt
            'message' => $isLastArchived
                ? 'Sprint baru berhasil dibuat karena sprint sebelumnya sudah diarsipkan.'
                : ($activeCount > 0
                    ? 'Sprint berhasil ditambahkan ke sprint aktif.'
                    : 'Sprint baru berhasil dibuat.')
        ]);

    } catch (\Throwable $e) {
        DB::rollBack();
        Log::error('Sprint archive error: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Server error',
            'error' => $e->getMessage()
        ], 500);
    }
}


        
public function archiveSprint(Request $request)
{
    $userId = Auth::id();

    DB::beginTransaction();
    try {
        // 🔹 Ambil semua sprint aktif (belum diarsipkan) milik user
        $allSprints = Sprint::where('created_by', $userId)
            ->whereNotNull('sprint_number')
            ->where('is_archived', 'no')
            ->get();

        // 🟢 Pisahkan sprint yang punya tanggal selesai dan yang belum
        $finishedGroups = $allSprints->whereNotNull('selesai')->groupBy('sprint_number');
        $unfinishedSprints = $allSprints->whereNull('selesai');

        $archivedCount = 0;
        $deletedCount = 0;

        // 🟢 1. Arsipkan sprint yang sudah selesai
        foreach ($finishedGroups as $sprintNumber => $sprints) {
            Sprint::where('created_by', $userId)
                ->where('sprint_number', $sprintNumber)
                ->update([
                    'is_archived' => 'yes',
                    'archived_at' => now(),
                ]);
            $archivedCount++;
        }

        // 🛑 2. Hapus sprint yang belum punya tanggal selesai (tidak menyentuh tabel inisiatif)
        if ($unfinishedSprints->isNotEmpty()) {
            $idsToDelete = $unfinishedSprints->pluck('id')->toArray();
            Sprint::whereIn('id', $idsToDelete)->delete();
            $deletedCount = count($idsToDelete);
        }

        DB::commit();

        if ($archivedCount === 0 && $deletedCount === 0) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada sprint yang bisa diarsipkan atau dihapus.',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => "Berhasil mengarsipkan {$archivedCount} sprint dan menghapus {$deletedCount} sprint yang belum selesai.",
        ]);

    } catch (\Throwable $e) {
        DB::rollBack();
        Log::error('Archive sprint error: ' . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Gagal mengarsipkan sprint!',
            'error' => $e->getMessage()
        ], 500);
    }
}


    
    
    public function createProject(Request $request)
    {
        $userId = Auth::id();

        try {
            $result = DB::transaction(function() use ($userId) {
                // Ambil max sprint_number milik user (0 kalau belum ada)
                $last = Sprint::where('created_by', $userId)->max('sprint_number') ?? 0;
                $newNumber = intval($last) + 1;

                // Buat sprint baru; fields selain yang diisi akan tetap NULL
                $sprint = Sprint::create([
                    'sprint_number' => $newNumber,
                    'created_by' => $userId,
                    // jangan isi task_id, inisiatif_id, mulai, selesai, status, archived_at
                ]);

                return [
                    'sprint' => $sprint,
                    'sprint_number' => $newNumber,
                ];
            });

            return response()->json([
                'success' => true,
                'sprint_number' => $result['sprint_number'],
                'sprint_id' => $result['sprint']->id,
            ]);
        } catch (\Throwable $e) {
            // log error jika perlu
            \Log::error('Failed to create sprint: '.$e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat sprint baru.'
            ], 500);
        }
    }
    
    
    public function autoCreate(Request $request)
    {
        $userId = auth()->id();
    
        // Hitung jumlah sprint user saat ini
        $sprintNumber = \App\Models\Sprint::where('created_by', $userId)->count() + 1;
    
        // Buat sprint baru
        $sprint = \App\Models\Sprint::create([
            'nama'        => 'Sprint ' . $sprintNumber,
            'status'      => 'progress',
            'created_by'  => $userId,
            'mulai'       => now(),
            'selesai'     => now()->addDays(14), // contoh durasi sprint 2 minggu
        ]);
    
        return response()->json([
            'success' => true,
            'sprint'  => $sprint,
            'redirect_url' => route('task.index'),
        ]);
    }
    
    
    public function getSidebarSprints()
    {
        $sprints = Sprint::where('created_by', auth()->id())
            ->whereNotNull('sprint_number')
            ->select('sprint_number')
            ->groupBy('sprint_number')
            ->orderBy('sprint_number', 'asc')
            ->get()
            ->map(fn($s) => [
                'id' => $s->sprint_number,
                'nama' => 'Sprint ' . $s->sprint_number
            ]);
    
        return response()->json($sprints);
    }
    
    
public function index(Request $request)
{
    // Update otomatis sprint overdue
    Sprint::where('status', 'progress')
        ->whereNotNull('selesai')
        ->where('selesai', '<', now())
        ->update(['status' => 'overdue']);

    // Ambil semua sprint milik user yang belum diarsipkan
    $sprints = Sprint::with(['task', 'inisiatif'])
        ->where('created_by', Auth::id())
        ->where(function($q) {
            $q->whereNull('is_archived')
              ->orWhere('is_archived', '!=', 'yes');
        })
        ->orderBy('sprint_number', 'asc')
        ->get();

    // Tentukan sprint aktif (terbaru atau berdasarkan request)
    if ($request->has('sprint_id')) {
        $currentSprint = $sprints->where('id', $request->sprint_id)->first();
    } else {
        $currentSprint = $sprints->last();
    }

    // Ambil nomor sprint terakhir untuk referensi
    $lastSprintNumber = $sprints->max('sprint_number') ?? 1;

    return view('sprints.index', compact('sprints', 'currentSprint', 'lastSprintNumber'));
}

public function addInisiatif(Request $request)
{
    $request->validate([
        'judul' => 'required|string|max:255',
    ]);

    $userId = Auth::id();

    DB::beginTransaction();
    try {
        // 📌 Cek apakah user punya sprint aktif
        $activeSprint = \App\Models\Sprint::where('is_archived', 'no')
            ->where('created_by', $userId)
            ->first();

        // 🆕 Kalau belum ada sprint aktif, buat baru
        if (!$activeSprint) {
            $activeSprint = \App\Models\Sprint::create([
                'task_id'       => null,
                'inisiatif_id'  => null,
                'status'        => 'progress',
                'mulai'         => now(),
                'selesai'       => null,
                'is_archived'   => 'no',
                'created_by'    => $userId,
            ]);
        }

        // 📌 Buat inisiatif baru (boleh task_id null)
        $inisiatif = \App\Models\Inisiatif::create([
            'task_id'    => $activeSprint->task_id,
            'judul'      => $request->judul,
            'created_by' => $userId,
        ]);

        // 📌 Hubungkan sprint ke inisiatif baru
        $activeSprint->update([
            'inisiatif_id' => $inisiatif->id,
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Inisiatif berhasil ditambahkan!',
            'data'    => [
                'inisiatif' => $inisiatif,
                'sprint'    => $activeSprint,
            ]
        ]);
    } catch (\Throwable $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Gagal menambahkan inisiatif',
            'error'   => $e->getMessage(),
        ], 500);
    }
}


    
    public function update(Request $request, $id)
    {
        $sprint = Sprint::findOrFail($id);
    
        $validated = $request->validate([
            'mulai'   => 'nullable|date',
            'selesai' => 'nullable|date|after_or_equal:mulai',
            'status'  => 'nullable|in:progress,done,overdue,canceled',
        ]);
    
        if ($request->has('mulai')) $sprint->mulai = $validated['mulai'];
        if ($request->has('selesai')) $sprint->selesai = $validated['selesai'];
        if ($request->has('status')) $sprint->status = $validated['status'];
    
        $sprint->save();
    
        if ($request->expectsJson()) {
            return response()->json([
                // 'success' => true,
                // 'message' => 'Sprint berhasil diperbarui',
                'redirect' => $sprint->status === 'done' 
                    ? route('sprints.gantt') 
                    : null
            ]);
        }
    
        return redirect()->route('sprints.index', ['sprint_ke' => $sprint->sprint_ke]);
    }
    
    
    
    public function sidebar()
    {
        $userId = Auth::id();
    
        // Ambil hanya 1 entri per sprint_number (tanpa duplikasi)
        $sprints = Sprint::where('created_by', $userId)
            ->whereNotNull('sprint_number')
            ->select('sprint_number')
            ->groupBy('sprint_number')
            ->orderBy('sprint_number', 'asc')
            ->get()
            ->map(function ($s) {
                return [
                    'id' => $s->sprint_number, // gunakan sprint_number sebagai ID unik sidebar
                    'nama' => 'Sprint ' . $s->sprint_number
                ];
            });
    
        return response()->json($sprints);
    }
    

    
 
 public function gantt(Request $request)
  {
        // === 1️⃣ Update otomatis sprint yang sudah lewat
        Sprint::where('status', 'progress')
            ->whereNotNull('selesai')
            ->where('selesai', '<', now())
            ->update(['status' => 'overdue']);
    
        // === 2️⃣ Ambil parameter dari URL
        $sprintNumber = $request->query('sprint');
        $readonly     = $request->boolean('readonly', false);
        $menteeId     = $request->query('mentee_id');
    
        // === 3️⃣ Base query
        $query = Sprint::with(['task', 'inisiatif'])
            ->where('status', '!=', 'cancelled');
    
        // Filter berdasarkan user (mentee atau user login)
        if ($menteeId) {
            $query->where('created_by', $menteeId);
        } else {
            $query->where('created_by', Auth::id());
        }
    
        // === 4️⃣ Jika parameter sprint kosong, ambil sprint terakhir user tsb
      if (empty($sprintNumber)) {
        $sprintNumber = Sprint::where('created_by', $menteeId ?? Auth::id())
            ->where('status', '!=', 'cancelled')
            ->max('sprint_number') ?? null;
    }
    
    // 🔹 Pastikan tetap minimal 1
    $sprintNumber = $sprintNumber ?: 1;
    
    
// === 5️⃣ Filter berdasarkan sprint number aktif
$query->where(function ($q) use ($sprintNumber) {
    $q->where('sprint_number', $sprintNumber)
      ->orWhereNull('sprint_number'); // tampilkan sprint yang belum di-archive
});
        // === 6️⃣ Ambil data
    $sprints = $query->orderBy('sprint_number', 'asc')
        ->get()
        ->map(function ($sprint) {
            $progress = 0;
            if ($sprint->status === 'done') {
                $progress = 100;
            } elseif ($sprint->status === 'progress') {
                $progress = 50;
            }
    
            return [
                'id'            => $sprint->id,
                'task'          => $sprint->task->judul ?? 'Tanpa Task',
                'inisiatif'     => $sprint->inisiatif->judul ?? 'Tanpa Inisiatif',
                'mulai'         => $sprint->mulai ? \Carbon\Carbon::parse($sprint->mulai)->format('Y-m-d') : null,
                'selesai'       => $sprint->selesai ? \Carbon\Carbon::parse($sprint->selesai)->format('Y-m-d') : null,
                'status'        => $sprint->status,
                'progress'      => $progress,
                'sprint_number' => $sprint->sprint_number ?? 1,
                'dependencies'  => null,
            ];
        });
    
    
        // === 7️⃣ Kirim ke view
        $isFirstSprint = $sprints->isEmpty();
        return view('sprints.gantt', compact('sprints', 'readonly', 'sprintNumber','isFirstSprint'));
    }
    
    
public function markDone($id)
{
    $sprint = Sprint::findOrFail($id);

    // 🛡️ Cegah update jika status overdue
    if ($sprint->status === 'overdue') {
        return back()->with('error', 'Inisiatif ini sudah overdue dan tidak bisa ditandai selesai.');
    }

    // ✅ Tandai selesai jika status bukan overdue
    $sprint->status = 'done';
    $sprint->save();

    return back()->with('success', 'Sprint ditandai selesai.');
}

    
    public function showInisiatif($taskId)
    {
        $task = Task::with(['inisiatifs' => function ($q) {
            $q->with(['sprint' => function ($sq) {
                $sq->where('created_by', Auth::id());
            }]);
        }])->findOrFail($taskId);
    
        return view('inisiatif.index', compact('task'));
    }
    
    
    public function destroy($id)
{
    $sprint = Sprint::where('id', $id)
        ->where('created_by', auth()->id())
        ->first();

    if (!$sprint) {
        return response()->json([
            'success' => false,
            'message' => 'Inisiatif tidak ditemukan'
        ], 404);
    }

    $sprint->delete();

    return response()->json([
        'success' => true,
        'message' => 'Inisiatif Disable'
    ]);
}

 
    
        
        
    }
