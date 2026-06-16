@extends('layouts.dashboard')

@section('content')

<!-- Banner Selamat Datang -->
<div class="mb-3">
    <div class="card text-white shadow-sm overflow-hidden"
         style="background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%); border: none;">
        <div class="card-body text-center py-3">
            <h2 class="fw-bold banner-text">Selamat datang di Mastermind Academy</h2>
            <p class="lead banner-subtext mb-0">Siap untuk memulai perubahan dan mengembangkan bisnis Anda!</p>
        </div>
    </div>
</div>

<!-- Panel Dashboard Pribadi -->
<div class="col-12 mb-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            Dashboard Pribadi
        </div>
        <div class="card-body">
            <div id="dashboard-stats" class="row gy-4"></div>

            <div id="overdue-alert" class="mt-3"></div>

            <!-- Tombol Mulai Sprint -->
            <button class="btn btn-primary mt-3 btn-lg w-100" id="startSprintBtn">
                <i class="bi bi-play-fill"></i> Buat Project Improvement Baru
            </button>
        </div>
    </div>
</div>

@php
    $defaultPersonal = [
        'totalMentee' => 0,
        'totalGrup'   => 0,
        'aktif'       => 0,
        'selesai'     => 0,
        'overdue'     => 0,
        'totalSprint' => 0, // 👈 tambah key sprint
    ];
@endphp

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
.banner-text {
    font-size: 1.8rem;
    opacity: 0;
    transform: translateY(-30px);
    animation: slideFadeIn 1s forwards 0.3s;
}
.banner-subtext {
    font-size: 1rem;
    opacity: 0;
    transform: translateY(-15px);
    animation: slideFadeIn 1s forwards 0.6s;
}
@keyframes slideFadeIn {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
@media (max-width: 768px) {
    .banner-text { font-size: 1.5rem; }
    .banner-subtext { font-size: 0.9rem; }
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const personal = @json($personal ?? $defaultPersonal);
    const dashboardStats = document.getElementById("dashboard-stats");
    const startBtn = document.getElementById("startSprintBtn");

    const hasActiveSprint = @json($hasActiveSprint ?? false);
    const hasArchivedSprint = @json($hasArchivedSprint ?? false);
    const nextSprintNumber = @json($nextSprintNumber ?? 1);

    // 🔹 Render Statistik Dashboard
    dashboardStats.innerHTML = `
        <div class="col-12 col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-warning text-dark text-center">Inisiatif</div>
                <div class="card-body">
                    <div class="row g-3 text-center">
                        <div class="col-6">
                            <div class="card text-dark bg-warning shadow-sm">
                                <div class="card-body">
                                    <small>Aktif</small>
                                    <h3 class="mb-0">${personal.aktif}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card text-white bg-success shadow-sm">
                                <div class="card-body">
                                    <small>Selesai</small>
                                    <h3 class="mb-0">${personal.selesai}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white text-center">Grup & Mentee</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="card text-white bg-info shadow-sm text-center h-100">
                                <div class="card-body">
                                    <small>Mentee</small>
                                    <h3 class="mb-0">${personal.totalMentee}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card text-white bg-secondary shadow-sm text-center h-100">
                                <div class="card-body">
                                    <small>Grup</small>
                                    <h3 class="mb-0">${personal.totalGrup}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 🟡 Kotak Sprint -->
        <div class="col-12 col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white text-center">Total Sprint</div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div class="text-center">
                        <i class="bi bi-kanban fs-1 text-dark"></i>
                        <h2 class="mt-2 mb-0">${personal.totalSprint}</h2>
                        <small>Sprint</small>
                    </div>
                </div>
            </div>
        </div>
    `;

    if (personal.overdue > 0) {
        document.getElementById("overdue-alert").innerHTML = `
            <div class="alert alert-danger mt-3 shadow-sm">
                <i class="bi bi-exclamation-triangle-fill"></i>
                Ada <strong>${personal.overdue}</strong> inisiatif yang melewati deadline!
            </div>
        `;
    }

    // 🟢 Logika tombol Buat Project Improvement Baru
    startBtn.addEventListener("click", function (e) {
        e.preventDefault();

        if (!hasActiveSprint && !hasArchivedSprint) {
            Swal.fire({
                title: 'Belum ada Sprint 🚀',
                text: 'Apakah Anda ingin memulai Sprint pertama Anda?',
                icon: 'info',
                confirmButtonText: 'Mulai Sekarang',
                confirmButtonColor: '#16a34a'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('task.index') }}";
                }
            });
        } 
        else if (hasArchivedSprint && !hasActiveSprint) {
            Swal.fire({
                title: `Mulai Sprint ke-${nextSprintNumber}? 🚀`,
                text: 'Anda akan memulai sprint baru.',
                icon: 'question',
                confirmButtonText: 'Mulai Sekarang',
                confirmButtonColor: '#16a34a'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('task.index') }}";
                }
            });
        } 
        else {
            Swal.fire({
                title: 'Sprint Belum Selesai ⏳',
                text: 'Anda masih memiliki sprint yang aktif. Apakah ingin memulai sprint baru?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Mulai Sprint Baru',
                cancelButtonText: 'Lanjutkan Sprint Aktif',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch("{{ route('sprints.archiveSprint') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({})
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: `Sprint ke-${nextSprintNumber + 1} Dimulai 🚀`,
                                text: 'Sprint lama telah diarsipkan.',
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = "{{ route('task.index') }}";
                            });
                        } else {
                            Swal.fire('Gagal', data.message || 'Tidak dapat memulai sprint baru.', 'error');
                        }
                    })
                    .catch(() => Swal.fire('Error', 'Terjadi kesalahan saat mengarsipkan sprint lama.', 'error'));
                } else {
                    window.location.href = "{{ route('sprints.index') }}";
                }
            });
        }
    });
});
</script>

@endsection
