<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Grup;
use App\Models\Mentee;
use App\Models\Sprint;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;


class GrupController extends Controller
{
    /**
     * Tampilkan daftar grup beserta mentee
     */
    public function index()
    {
       // hanya ambil grup yang dibuat oleh user yang sedang login
    $grup = Grup::with('mentees')
                ->where('created_by', Auth::id())
                ->get();
    $mentees = Mentee::where('created_by', Auth::id())->get();

    return view('grup.index', compact('grup', 'mentees'));
    }
    
public function show($id)
{
    // Ambil grup + mentee + user + sprint
    $grup = Grup::with(['mentees.user.sprints'])->findOrFail($id);

    // Ambil mentee yang BELUM masuk ke grup ini
    $mentees = Mentee::with('user')
        ->whereDoesntHave('grups', function ($q) use ($id) {
            $q->where('grup_id', $id);
        })
        ->get();

    // Hitung progress sprint per mentee (langsung inject ke user)
    foreach ($grup->mentees as $mentee) {
        $sprints = $mentee->user->sprints ?? collect();

        $mentee->user->sprints_progress_count = $sprints
            ->whereNotIn('status', ['selesai','done','Done'])
            ->count();

        $mentee->user->sprints_done_count = $sprints
            ->whereIn('status', ['selesai','done','Done'])
            ->count();

        $mentee->user->sprints_overdue_count = $sprints
            ->where('selesai', '<', now())
            ->whereNotIn('status', ['selesai','done','Done'])
            ->count();
    }

    return view('grup.show', compact('grup', 'mentees'));
}


    /**
     * Simpan grup baru
     */
public function storeMenteeBaru(Request $request)
{
    $request->validate([
        'name'          => 'required|string|max:255',
        'email'         => 'required|email|unique:users,email',
        'password'      => 'required|min:6',
        'omset'         => 'nullable|string',
        'level'         => 'nullable|string',
        'wa'            => 'nullable|string',
        'provinsi_id'   => 'nullable|string',
        'provinsi_nama' => 'nullable|string',
        'kota_id'       => 'nullable|string',
        'kota_nama'     => 'nullable|string',
        'grup'          => 'required|string', // ✅ wajib isi grup
    ]);

    DB::beginTransaction();
    try {
        // 1. Buat akun User untuk mentee
        $user = User::create([
            'name'           => $request->name,
            'email'          => $request->email,
            'password'       => Hash::make($request->password),
            'omset'          => $request->omset,
            'level'          => $request->level,
            'wa'             => $request->wa,
            'grup'           => $request->grup,
            'provinsi_id'    => $request->provinsi_id,
            'provinsi_nama'  => $request->provinsi_nama,
            'kota_id'        => $request->kota_id,
            'kota_nama'      => $request->kota_nama,
            'role'           => 'mentee', // ✅ role untuk mentee
        ]);

        // 2. Simpan data mentee ke tabel mentee
        $mentee = Mentee::create([
            'user_id'        => $user->id,
            'nama'           => $request->name,
            'omset'          => $request->omset,
            'level'          => $request->level,
            'wa'             => $request->wa,
            'grup'           => $request->grup,
            'provinsi_id'    => $request->provinsi_id,
            'provinsi_nama'  => $request->provinsi_nama,
            'kota_id'        => $request->kota_id,
            'kota_nama'      => $request->kota_nama,
            'created_by'     => Auth::id(),
        ]);

        // 3. Tambahkan mentee ke tabel pivot grup (jika kamu punya tabel relasi grup-mentee)
        GrupMentee::create([
            'grup_id'   => $request->grup,  // ID grup dari form
            'mentee_id' => $mentee->id,
        ]);

        DB::commit();
        return redirect()->back()->with('success', '✅ Mentee berhasil dibuat dan langsung dimasukkan ke grup!');
    } catch (\Throwable $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Gagal membuat mentee: ' . $e->getMessage());
    }
}

     
 public function store(Request $request)
{
    $request->validate([
        'nama_grup' => 'required|string|max:255',
    ]);

    $grup = Grup::create([
        'nama_grup' => $request->nama_grup,
        'deskripsi' => $request->deskripsi,
        'created_by' => Auth::id(),
    ]);

    // jika request AJAX → return JSON
    if ($request->ajax()) {
        return response()->json([
            'success' => true,
            'group' => [
                'id' => $grup->id,
                'nama_grup' => $grup->nama_grup
            ]
        ]);
    }

    return redirect()->back()->with('success', 'Grup berhasil dibuat!');
}


    /**
     * Tambahkan mentee ke grup (maksimal 10 per grup)
     */
    public function tambahMentee(Request $request, $id)
    {
          $request->validate([
        'mentee_id' => 'required|exists:mentees,id',
    ]);

    $grup = Grup::withCount('mentees')->findOrFail($id);

    if ($grup->mentees_count >= 10) {
        return redirect()->back()->with('error', 'Grup sudah penuh (maksimal 10 mentee)');
    }

    $grup->mentees()->attach($request->mentee_id); // pakai pivot

    return redirect()->back()->with('success', 'Mentee berhasil ditambahkan ke grup!');
    }

    /**
     * Hapus mentee dari grup
     */
 public function hapusMentee($grupId, $menteeId)
{
    $grup = Grup::findOrFail($grupId);
    $mentee = Mentee::findOrFail($menteeId);

    // detach hanya mentee tersebut dari grup ini
    $grup->mentees()->detach($mentee->id);

    return redirect()->back()->with('success', 'Mentee berhasil dihapus dari grup!');
}

public function update(Request $request, $id)
{
    $request->validate([
        'nama_grup' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
    ]);

    $grup = Grup::where('created_by', Auth::id())->findOrFail($id);
    $grup->update([
        'nama_grup' => $request->nama_grup,
        'deskripsi' => $request->deskripsi,
    ]);

    return redirect()->back()->with('success', 'Grup berhasil diperbarui!');
}

/**
 * Hapus grup
 */
 
 public function sidebar()
{
    $groups = Grup::where('created_by', Auth::id())
        ->orderBy('id')
        ->get(['id', 'nama_grup']);

    return response()->json($groups);
}



 
 
public function destroy($id)
{
    $grup = Grup::where('created_by', Auth::id())->findOrFail($id);

    // detach mentee dulu biar bersih di pivot
    $grup->mentees()->detach();

    $grup->delete();

    return redirect()->back()->with('success', 'Grup berhasil dihapus!');
}

}
