@extends('layouts.dashboard')

@section('content')
<h1 class="mb-4">Dashboard Anda</h1>
@include('components.wizard')

<div class="row">
    <!-- Panel Dashboard Pribadi -->
    <div class="col-12 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                Dashboard Pribadi
            </div>
            <div class="card-body text-center">
                <div id="dashboard-stats" class="row gy-3"></div>

                <h6 class="mt-4">Presentase Task Selesai:</h6>
                <div class="progress mb-2">
                    <div id="progress-bar" class="progress-bar bg-success" role="progressbar" style="width: 0%">
                        0%
                    </div>
                </div>

                <div id="overdue-alert"></div>

                <a href="{{ route('task.index') }}" class="btn btn-primary mt-3">
                    <i class="bi bi-play-fill"></i> Buat Sprint
                </a>
            </div>
        </div>
    </div>

    <!-- Panel Monitoring Mentee -->
    <div class="col-12 mb-4">
        <h4 class="mb-3">Monitoring Mentee</h4>

        <!-- Jika banyak mentee: grid responsif -->
        <div id="mentee-dashboard" class="row g-3">
            <!-- JS akan mengisi konten di sini -->
        </div>

        <!-- Pesan ketika belum ada mentee -->
        <div id="mentee-empty" class="text-center text-muted mt-3 d-none">
            Belum ada mentee untuk dipantau.
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* sedikit styling tambahan agar tampilan lebih menarik */
.mentee-card .card-header {
    font-weight: 600;
}
.mentee-card .badge-level {
    font-size: 0.75rem;
    margin-left: 6px;
}
.activity-badge { font-size: 0.8rem; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- Data dari controller (pastikan controller mengirim $personal dan $mentees) ---
    // contoh struktur yang diharapkan:
    // personal = { totalMentee: 6, aktif: 3, selesai: 12, overdue: 1 }
    // mentees = [
    //   { id:1, name: 'Yasmin', level: 'Start-Up', keterangan: 'Butuh bimbingan', wa:'0812..', kota:'Solo',
    //     tasks: [{status:'selesai'}, {status:'aktif'}, {status:'overdue'}],
    //     activities: ['Selesai Task A','Mulai Task B']
    //   }, ... ]
const personal = <?php echo json_encode($personal ?? ['totalMentee'=>0, 'aktif'=>0, 'selesai'=>0, 'overdue'=>0]); ?>;

    const mentees = @json($mentees ?? []);

    // --- Render Dashboard Pribadi ---
    const dashboardStats = document.getElementById('dashboard-stats');

    function safeNum(v){ return (typeof v === 'number') ? v : (parseInt(v) || 0); }

    const totalMentee = safeNum(personal.totalMentee);
    const aktif = safeNum(personal.aktif);
    const selesai = safeNum(personal.selesai);
    const overdue = safeNum(personal.overdue);

    dashboardStats.innerHTML = `
        <div class="col-12 col-md-4">
            <div class="card text-white bg-info shadow-sm">
                <div class="card-body text-center">
                    <small>Total Mentee</small>
                    <h3 class="mb-0">${totalMentee}</h3>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card text-white bg-warning shadow-sm">
                <div class="card-body text-center">
                    <small>Task Aktif</small>
                    <h3 class="mb-0">${aktif}</h3>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="card text-white bg-success shadow-sm">
                <div class="card-body text-center">
                    <small>Task Selesai</small>
                    <h3 class="mb-0">${selesai}</h3>
                </div>
            </div>
        </div>
    `;

    // progress bar pribadi
    const totalTask = aktif + selesai + overdue;
    const progressPercent = totalTask > 0 ? Math.round(selesai / totalTask * 100) : 0;
    const progressBar = document.getElementById('progress-bar');
    progressBar.style.width = progressPercent + '%';
    progressBar.textContent = progressPercent + '%';

    // warna progress tergantung nilai
    progressBar.classList.remove('bg-success','bg-warning','bg-danger');
    if (progressPercent >= 80) progressBar.classList.add('bg-success');
    else if (progressPercent >= 40) progressBar.classList.add('bg-warning');
    else progressBar.classList.add('bg-danger');

    // overdue alert
    const overdueAlert = document.getElementById('overdue-alert');
    if (overdue > 0) {
        overdueAlert.innerHTML = `<div class="alert alert-danger p-2">⚠️ ${overdue} Task sudah jatuh tempo!</div>`;
    } else {
        overdueAlert.innerHTML = '';
    }

    // --- Render Monitoring Mentee ---
    const menteeDashboard = document.getElementById('mentee-dashboard');
    const menteeEmpty = document.getElementById('mentee-empty');

    if (!mentees || mentees.length === 0) {
        menteeEmpty.classList.remove('d-none');
        menteeDashboard.innerHTML = '';
        return;
    } else {
        menteeEmpty.classList.add('d-none');
    }

    menteeDashboard.innerHTML = ''; // reset

    mentees.forEach((m) => {
        // ambil nama (support 'user' relasi atau langsung 'name')
        const name = (m.user && m.user.name) ? m.user.name : (m.name || m.nama || '—');
        const level = m.level || (m.user && m.user.level) || '-';
        const keterangan = m.keterangan || '-';
        const wa = m.wa || '-';
        const kota_nama = m.kota_nama || '-';

        // hitung task jika data tasks tersedia, kalau tidak: default 0
        const tasks = Array.isArray(m.tasks) ? m.tasks : [];
        const selesaiCount = tasks.filter(t => (t.status || '').toLowerCase() === 'selesai').length;
        const aktifCount   = tasks.filter(t => (t.status || '').toLowerCase() === 'aktif' || (t.status || '').toLowerCase() === 'progress' || (t.status || '').toLowerCase() === 'berjalan').length;
        const overdueCount = tasks.filter(t => (t.status || '').toLowerCase() === 'overdue').length;

        const total = selesaiCount + aktifCount + overdueCount;
        const progress = total > 0 ? Math.round(selesaiCount / total * 100) : 0;

        // activities
        const activities = Array.isArray(m.activities) ? m.activities : [];

        // HTML card per mentee
        const col = document.createElement('div');
        col.className = 'col-12 col-md-6 col-lg-4';

        col.innerHTML = `
            <div class="card mentee-card shadow-sm h-100 border-0">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <strong>${name}</strong>
                        <span class="badge bg-secondary badge-level">${level}</span>
                    </div>
                    <div><small class="text-muted">${kota_nama}</small></div>
                </div>
                <div class="card-body">
                    <p class="mb-2"><small><strong>Keterangan:</strong> ${keterangan}</small></p>

                    <div class="progress mb-3">
                        <div class="progress-bar" role="progressbar" style="width: ${progress}%">${progress}%</div>
                    </div>

                    <div class="row text-center mb-3">
                        <div class="col-4">
                            <div class="card text-white bg-success shadow-sm">
                                <div class="card-body p-2">
                                    <small>Selesai</small>
                                    <h5 class="mb-0">${selesaiCount}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card text-white bg-warning shadow-sm">
                                <div class="card-body p-2">
                                    <small>Aktif</small>
                                    <h5 class="mb-0">${aktifCount}</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card text-white bg-danger shadow-sm">
                                <div class="card-body p-2">
                                    <small>Overdue</small>
                                    <h5 class="mb-0">${overdueCount}</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    ${overdueCount > 0 ? `<div class="alert alert-danger p-2 mb-2">⚠️ ${overdueCount} task jatuh tempo!</div>` : ''}

                    <div class="mt-2">
                        <small class="text-muted">WA: ${wa}</small><br>
                        <small class="text-muted">Aktivitas terbaru:</small>
                        <div class="mt-1">
                            ${activities.length ? activities.slice(0,3).map(a => `<span class="badge bg-primary activity-badge me-1">${a}</span>`).join('') : '<small class="text-muted">-</small>'}
                        </div>
                    </div>
                </div>
            </div>
        `;

        // set warna progress bar per mentee
        const pb = col.querySelector('.progress-bar');
        pb.classList.add(progress >= 80 ? 'bg-success' : (progress >= 40 ? 'bg-warning' : 'bg-danger'));

        menteeDashboard.appendChild(col);
    });
});
</script>
@endpush
