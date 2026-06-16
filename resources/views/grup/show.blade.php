@extends('layouts.dashboard')

@section('content')
<div class="container">

    {{-- ==================== JUDUL ==================== --}}
    <h1 class="mb-4">
        <i class="bi bi-people-fill text-success"></i>
        Grup: <span class="text-primary">{{ $grup->nama_grup }}</span>
    </h1>

    {{-- ==================== DAFTAR MENTEE ==================== --}}
    <div class="card shadow border-2 rounded-3 mb-5">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center rounded-top">
            <h5 class="mb-0">
                <i class="bi bi-person-lines-fill me-2"></i> Daftar Mentee
            </h5>
            <a href="{{ route('grup.index') }}" class="btn btn-light btn-sm fw-bold shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card-body">
            <ul class="list-group list-group-flush">
                @forelse($grup->mentees as $m)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fw-semibold text-dark">
                            <i class="bi bi-person-circle text-primary me-2"></i>
                            {{ $loop->iteration }}. {{ $m->user->name }}
                        </span>
                        <form action="{{ route('grup.hapusMentee', [$grup->id, $m->id]) }}" method="POST"
                              onsubmit="return confirm('Hapus mentee dari grup ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1 shadow-sm">
                                <i class="bi bi-x-lg"></i> Hapus
                            </button>
                        </form>
                    </li>
                @empty
                    <li class="list-group-item text-muted fst-italic text-center">
                        Belum ada mentee
                    </li>
                @endforelse
            </ul>
        </div>
    </div>

{{-- Panel Tambah Mentee Baru --}}
<div class="card mt-4 shadow-sm border-2">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span>👤 Tambah Mentee Baru ke Grup Ini</span>
        <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahMenteeBaru">
            + Tambah Mentee Baru
        </button>
    </div>
</div>

<!-- Modal Tambah Mentee Baru -->
<div class="modal fade" id="modalTambahMenteeBaru" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('grup.storeMenteeBaru', $grup->id) }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Mentee Baru ke {{ $grup->nama_grup }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    {{-- Nama --}}
                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    {{-- Email --}}
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    {{-- Password --}}
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    {{-- Omset & Level --}}
                    <div class="mb-3">
                        <label>Omset</label>
                        <select id="omsetTambah{{ $grup->id }}" name="omset" class="form-control" required>
                            <option value="">-- Pilih Omset --</option>
                            <option value="0-100">0 - 100 Juta</option>
                            <option value="100-300">100 - 300 Juta</option>
                            <option value="300-500">300 - 500 Juta</option>
                            <option value="500-1000">500 Juta - 1 M</option>
                            <option value="1000-up">> 1 M</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Level</label>
                        <input type="text" id="level_text_tambah{{ $grup->id }}" class="form-control" readonly>
                        <input type="hidden" name="level" id="level_tambah{{ $grup->id }}">
                    </div>

                    {{-- WA --}}
                    <div class="mb-3">
                        <label>Nomor WA</label>
                        <input type="text" name="wa" class="form-control">
                    </div>

                    {{-- Wilayah --}}
                    <div class="form-group">
                        <label for="provinsi">Provinsi</label>
                        <select id="provinsi" class="form-control" name="provinsi_id" required></select>
                        <input type="hidden" name="provinsi_nama" id="provinsi_nama">
                    </div>

                    <div class="form-group mt-3">
                        <label for="kota">Kota</label>
                        <select id="kota" class="form-control" name="kota_id" required></select>
                        <input type="hidden" name="kota_nama" id="kota_nama">
                    </div>
                </div>
                
                     


                    {{-- Script Ambil Wilayah --}}
                    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                    <script>
                        fetch('/wilayah/provinsi')
                            .then(res => res.json())
                            .then(data => {
                                data.forEach(prov => {
                                    $('#provinsi').append(`<option value="${prov.id}" data-nama="${prov.name}">${prov.name}</option>`);
                                });
                            });

                        $('#provinsi').on('change', function() {
                            const id = $(this).val();
                            const nama = $(this).find('option:selected').text();
                            $('#provinsi_nama').val(nama);

                            fetch(`/wilayah/kota/${id}`)
                                .then(res => res.json())
                                .then(data => {
                                    $('#kota').html('<option value="">Pilih Kota</option>');
                                    data.forEach(kota => {
                                        $('#kota').append(`<option value="${kota.id}" data-nama="${kota.name}">${kota.name}</option>`);
                                    });
                                });
                        });

                        $('#kota').on('change', function() {
                            const nama = $(this).find('option:selected').text();
                            $('#kota_nama').val(nama);
                        });
                    </script>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function getLevel(val) {
    switch (val) {
        case '0-100': return 'Start-Up 🚀';
        case '100-300': return 'Stand-Up 💪';
        case '300-500': return 'Step-Up 📈';
        case '500-1000': return 'Grow-Up 🌱';
        case '1000-up': return 'Scale-Up 🌍';
        default: return '';
    }
}
document.getElementById('omsetTambah{{ $grup->id }}').addEventListener('change', function() {
    let level = getLevel(this.value);
    document.getElementById('level_text_tambah{{ $grup->id }}').value = level;
    document.getElementById('level_tambah{{ $grup->id }}').value = level;
});
</script>

        <br>
        <br>

    {{-- ==================== DASHBOARD MENTEE ==================== --}}
    <h1 class="mb-4">
        <i class="bi bi-bar-chart-line text-primary"></i> Dashboard Mentee
    </h1>

    <div class="row">
        @foreach($grup->mentees as $m)
            <div class="col-md-6 mb-4">
                <div class="card shadow-lg h-100">

                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <span class="fw-bold">
                            <i class="bi bi-person-circle me-2"></i>{{ $m->user->name }}
                        </span>
                        <span class="badge bg-light text-dark">{{ $m->kota_nama ?? '-' }}</span>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-4">
                                <div class="border rounded text-center p-3 h-100">
                                    <span class="fw-bold text-primary">Aktif</span>
                                    <div class="fs-5 mt-2">{{ $m->user->sprints_progress_count }}</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border rounded text-center p-3 h-100">
                                    <span class="fw-bold text-success">Selesai</span>
                                    <div class="fs-5 mt-2">{{ $m->user->sprints_done_count }}</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border rounded text-center p-3 h-100">
                                    <span class="fw-bold text-danger">Overdue</span>
                                    <div class="fs-5 mt-2">{{ $m->user->sprints_overdue_count }}</div>
                                </div>
                            </div>

                            <div class="col-12 mt-3">
                                <div class="border rounded text-center p-3 bg-light">
                                    <span class="fw-bold text-dark">Jumlah Inisiatif</span>
                                    <div class="fs-4 mt-2">{{ $m->user->sprints->count() }}</div>
                                </div>
                            </div>
                        </div>

                        {{-- Daftar Sprint --}}
                        @if($m->user->sprints->count())
                            <div class="accordion mt-3" id="accordionSprint{{ $m->id }}">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading{{ $m->id }}">
                                        <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapse{{ $m->id }}"
                                                aria-expanded="false"
                                                aria-controls="collapse{{ $m->id }}">
                                            📂 Daftar Sprint
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $m->id }}" class="accordion-collapse collapse">
                                        <div class="accordion-body">
                                            <ul class="list-group">
                                                @foreach($m->user->sprints->groupBy('sprint_number') as $sprintNumber => $sprints)
                                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                                        <span class="fw-bold">Sprint {{ $sprintNumber }}</span>
                                                        <a href="{{ route('sprints.gantt') }}?sprint={{ $sprintNumber }}&mentee_id={{ $m->user->id }}&readonly=1"
                                                           class="btn btn-sm btn-outline-primary rounded-pill">
                                                            <i class="bi bi-bar-chart-line"></i> Lihat
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <p class="text-muted fst-italic mt-3">Belum ada sprint</p>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
