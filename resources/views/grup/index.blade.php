@extends('layouts.dashboard')

@section('content')
<div class="container">
    <h1 class="mb-4">👥 Daftar Grup</h1>

    <!-- ✅ Pesan alert -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <!-- ✅ Panel Grup -->
        <div class="col-md-12 mb-4">
            <div class="card shadow border-2 rounded-3">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center rounded-top">
                    <h5 class="mb-0"><i class="bi bi-people-fill me-2"></i>Daftar Grup</h5>
                    <button class="btn btn-light btn-sm fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahGrup">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Grup
                    </button>
                </div>
                <div class="card-body">
                    @forelse($grup as $g)
                        <div class="card mb-4 border rounded-3 shadow-lg">
                            
                            <!-- Header Grup -->
                            <div class="card-header bg-light d-flex justify-content-between align-items-center rounded-top-3 border-bottom">
                                <h6 class="fw-bold mb-0">
                                    <span class="px-3 py-2 rounded-pill text-white fs-6 shadow-sm"
                                          style="background: linear-gradient(90deg, #ff7f50, #dc3545);">
                                        {{ $loop->iteration }}. {{ $g->nama_grup }}
                                    </span>
                                </h6>

                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge rounded-pill bg-primary px-3 py-2 shadow-sm">
                                        <i class="bi bi-people-fill me-1"></i>{{ $g->mentees->count() }}/10
                                    </span>

                                    <!-- Tombol Edit -->
                                    <button class="btn btn-sm btn-outline-warning rounded-pill shadow-sm"
                                            data-bs-toggle="modal" data-bs-target="#modalEditGrup{{ $g->id }}">
                                       Edit Grup
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('grup.destroy', $g->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin hapus grup ini? Semua mentee di dalamnya akan terlepas.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger rounded-pill shadow-sm">
                                        Hapus Grup
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Body Card -->
                            <div class="card-body pt-2 pb-3">
                                <!-- List mentee -->
                                <ul class="list-group list-group-flush">
                                    @forelse($g->mentees as $m)
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <span class="fw-semibold text-dark">
                                                <i class="bi bi-person-circle text-primary me-2"></i>
                                                {{ $loop->iteration }}. {{ $m->user->name }}
                                            </span>
                                            <form action="{{ route('grup.hapusMentee', [$g->id, $m->id]) }}" method="POST"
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

                                <!-- Form tambah mentee -->
                                @if($g->mentees->count() < 10)
                                    <form action="{{ route('grup.tambahMentee', $g->id) }}" method="POST" class="d-flex mt-3">
                                        @csrf
                                        <select name="mentee_id" class="form-select form-select-sm me-2 rounded-pill shadow-sm" required>
                                            <option value="">-- Pilih Mentee --</option>
                                            @foreach($mentees as $m)
                                                @if(!$m->grups->contains($g->id))
                                                    <option value="{{ $m->id }}">{{ $m->user->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-success rounded-pill shadow-sm">
                                            <i class="bi bi-person-plus-fill me-1"></i>Tambah
                                        </button>
                                    </form>
                                @else
                                    <div class="alert alert-danger mt-3 mb-0 py-2 px-3 rounded-3 shadow-sm">
                                        🚫 Grup sudah penuh (10 orang)
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Modal Edit Grup (HARUS dalam loop) -->
                        <div class="modal fade" id="modalEditGrup{{ $g->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form action="{{ route('grup.update', $g->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-content">
                                        <div class="modal-header bg-warning text-white">
                                            <h5 class="modal-title">Edit Grup</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label>Nama Grup</label>
                                                <input type="text" name="nama_grup" class="form-control" 
                                                       value="{{ $g->nama_grup }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Deskripsi</label>
                                                <textarea name="deskripsi" class="form-control">{{ $g->deskripsi }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-warning">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted fst-italic">Belum ada grup</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Grup -->
<div class="modal fade" id="modalTambahGrup" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('grup.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Tambah Grup</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Grup</label>
                        <input type="text" name="nama_grup" class="form-control" required>
                    </div>
                    {{-- Kalau mau aktifkan deskripsi tinggal buka --}}
                    {{-- <div class="mb-3">
                        <label>Deskripsi</label>
                        <textarea name="deskripsi" class="form-control"></textarea>
                    </div> --}}
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function(){
    $('form[action="{{ route('grup.store') }}"]').on('submit', function(e){
        e.preventDefault();

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            success: function(res){
                if(res.success){
                    // tambahkan ke sidebar
                    $('#sidebarGrup').append(`
                        <a class="collapse-item" href="/grup/${res.group.id}">
                            ${res.group.nama_grup}
                        </a>
                    `);

                    // tutup modal + reset form
                    $('#modalTambahGrup').modal('hide');
                    $('form[action="{{ route('grup.store') }}"]')[0].reset();

                    // tampilkan notifikasi
                    alert("Grup berhasil ditambahkan!");
                }
            }
        });
    });
});
</script>
@endpush
