<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MenteeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InisiatifController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\SprintController;
use App\Http\Controllers\WilayahController;

use App\Models\Mentee;
use App\Models\Sprint;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('Welcome');
});

Route::get('/home', function () {
    return view('home');
})->name('dashboard');

Route::get('/promo', function () {
    return view('promo');
})->name('promo');



// Route::get('/task', function () {
//     return view('task.index');
// })->name('task.index');

// Route::get('/sprints', function () {
//     return view('sprints.index');
// })->name('sprints.index', ['sprints' => App\Models\Sprint::all()]);


// Sprint Ganchart


Route::get('/peserta', function () {
    return view('peserta.index', ['mentees' => App\Models\Mentee::all()]);
})->name('peserta.index');

// Batasi akses ke route ini hanya untuk role 'admin'



Route::get('/coach', function () {
    return view('coach.index');
})->name('coach.index');

Route::get('/settings', function () {
    return view('settings.index');
})->name('settings.index');


// Admin
Route::middleware(['auth', 'role:admin'])->get('/admin/dashboard', function () {
    return view('dashboard.admin');
})->name('admin.dashboard');

// Coach
use App\Http\Controllers\CoachDashboardController;

Route::middleware(['auth', 'role:coach'])
    ->get('/coach/dashboard', [CoachDashboardController::class, 'index'])
    ->name('coach.dashboard');

// Ongkir Routes
Route::get('/ongkir/provinsi', [OngkirController::class, 'getProvinsi'])->name('ongkir.provinsi');
Route::get('/ongkir/kota', [OngkirController::class, 'getKota'])->name('ongkir.kota');



// Peserta
Route::middleware(['auth', 'role:peserta'])->get('/peserta/dashboard', function () {
    return view('dashboard.peserta');
})->name('peserta.dashboard');






// Hanya admin/coach yang bisa akses monitoring semua peserta
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

use App\Http\Controllers\TaskDashboardController;

Route::get('/task', [TaskDashboardController::class, 'index'])->name('task.index');

// Tambah Inisiatif

Route::post('/inisiatif', [InisiatifController::class, 'store'])->name('inisiatif.store');
Route::patch('/inisiatif/{id}/toggle', [InisiatifController::class, 'toggle'])->name('inisiatif.toggle');


// crud mentee

Route::resource('mentees', MenteeController::class);
Route::get('/peserta', [MenteeController::class, 'index'])->name('peserta.index');



Route::post('/inisiatif/update-tanggal-ajax', [InisiatifController::class, 'updateTanggalAjax'])
    ->name('inisiatif.update-tanggal-ajax');

//Wilayah
Route::get('/wilayah/provinsi', [WilayahController::class, 'getProvinces']);
Route::get('/wilayah/kota/{id}', [WilayahController::class, 'getCities']);

// Mark Done
Route::post('/sprints/{id}/done', [SprintController::class, 'markDone']);

// Cancel
Route::match(['post','put'], '/sprints/{id}/toggle', [SprintController::class, 'toggle']);

// Archive
Route::post('/sprints/archive', [SprintController::class, 'archiveSprint'])->name('sprints.archiveSprint');



// Sprint

// Route::resource('sprints', SprintController::class);
Route::get('/sprints', [SprintController::class, 'index'])->name('sprints.index');
Route::post('/sprints', [SprintController::class, 'store'])->name('sprints.store');
Route::put('/sprints/{id}', [SprintController::class, 'update'])->name('sprints.update');
Route::get('/sprints/gantt', [SprintController::class, 'gantt'])->name('sprints.gantt');

// Dashboard
// use App\Http\Controllers\CoachDashboardController;

// Route::middleware(['auth','role:coach'])
//     ->get('/coach/dashboard', [CoachDashboardController::class, 'index'])
//     ->name('coach.dashboard');



// Tambah inisiatif
Route::post('/inisiatif', [SprintController::class, 'addInisiatif'])
    ->name('inisiatif.add');






use App\Http\Controllers\GrupController;
Route::resource('grup', GrupController::class);

Route::get('/grup/{id}', [GrupController::class, 'show'])->name('grup.show');

// web.php
Route::get('/sprints/{id}/embed', [SprintController::class, 'embed'])->name('sprints.gantt.embed');


Route::put('/grup/{id}', [GrupController::class, 'update'])->name('grup.update');
Route::delete('/grup/{id}', [GrupController::class, 'destroy'])->name('grup.destroy');


Route::prefix('mentee')->group(function () {
    Route::get('/', [GrupController::class, 'index'])->name('mentee.index');
    Route::post('/grup/store', [GrupController::class, 'store'])->name('grup.store');
    Route::post('/grup/{id}/tambah-mentee', [GrupController::class, 'tambahMentee'])->name('grup.tambahMentee');
Route::delete('/grup/{grupId}/mentee/{menteeId}', [GrupController::class, 'hapusMentee'])
    ->name('grup.hapusMentee');

});

// Sidebar Sprint
Route::get('/sidebar/sprints', [SprintController::class, 'sidebar'])->name('sprints.sidebar');



// Route::post('/sprints/{id}/done', function ($id) {
//     $sprint = \App\Models\Sprint::findOrFail($id);
//     $sprint->status = 'done';
//     $sprint->save();

//     return response()->json(['success' => true]);
// })->name('sprints.done');

Route::delete('/sprints/{id}', [SprintController::class, 'destroy'])->name('sprints.destroy');

// route simpan materi pribadi
Route::post('/materi/store', [MateriController::class, 'store'])->name('materi.store');

// Tambah mentee dari grup
Route::post('/grup/{id}/mentee-baru', [GrupController::class, 'storeMenteeBaru'])->name('grup.storeMenteeBaru');

Route::post('/sprints/auto-create', [\App\Http\Controllers\SprintController::class, 'autoCreate'])->name('sprints.autoCreate');
Route::get('/sidebar/sprints', [App\Http\Controllers\SprintController::class, 'getSidebarSprints'])
    ->name('sprints.sidebar');

// routes/web.php sprint buat improvement
Route::middleware('auth')->group(function() {
    Route::post('/sprints/new-project', [\App\Http\Controllers\SprintController::class, 'createProject'])
         ->name('sprints.create_project');
});

// preview dulu
Route::get('/sprints/preview', [App\Http\Controllers\SprintController::class, 'preview'])->name('sprints.preview');

// Hapus Inisiatif
Route::delete('/sprints/{id}', [SprintController::class, 'destroy'])->name('sprints.destroy');

// Archive Sprint
Route::post('/sprints/archive', [SprintController::class, 'archive'])->name('sprints.archive');

// Archive
Route::post('/sprints/archiveSprint', [SprintController::class, 'archiveSprint'])->name('sprints.archiveSprint');
