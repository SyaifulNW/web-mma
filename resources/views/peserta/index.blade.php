@extends('layouts.dashboard')

@section('content')
<div class="container">
    <h1 class="mb-4">📋 Daftar Mentee</h1>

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
        <!-- ✅ Panel Mentee -->
        <div class="col-md-12 mb-4">
            <div class="card shadow-sm border-2">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <span>👥 Daftar Mentee</span>
                    <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahMentee">
                        + Tambah Mentee
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Level</th>
                                    <th>WA</th>
                                    <th>Kota</th>
                                    <th>Grup</th>
                                    <th width="80">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($mentees as $mentee)
                                <tr>
                                    <td>{{ $mentee->user->name }}</td>
                                    <td>{{ $mentee->user->email }}</td>
                                    <td>{{ $mentee->level ?? '-' }}</td>
                                    <td>{{ $mentee->wa ?? '-' }}</td>
                                    <td>{{ $mentee->kota_nama ?? '-' }}</td>
<td>
@if($mentee->grups->count())
    @foreach($mentee->grups as $g)
        <span class="badge bg-primary">{{ $g->nama_grup }}</span>
    @endforeach
@else
    <span class="text-muted">-</span>
@endif
</td>

                                    
                                  <td>
                                <!-- Tombol Edit -->
    <button type="button" class="btn btn-warning btn-sm text-white" data-bs-toggle="modal" data-bs-target="#modalEditMentee{{ $mentee->id }}">
        Edit
    </button>
    
    
     <div class="modal fade" id="modalEditMentee{{ $mentee->id }}" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('mentees.update', $mentee->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title">Edit Mentee</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Nama</label>
                            <input type="text" name="name" class="form-control" value="{{ $mentee->user->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $mentee->user->email }}" required>
                        </div>
                        <div class="mb-3">
                            <label>Password <small class="text-muted">(kosongkan jika tidak ingin ganti)</small></label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Omset</label>
                            <select id="omsetEdit{{ $mentee->id }}" name="omset" class="form-control omset-select" data-target="{{ $mentee->id }}" required>
                                <option value="">-- Pilih Level --</option>
                                <option value="0-100" {{ $mentee->omset == '0-100' ? 'selected' : '' }}>0 - 100 Juta</option>
                                <option value="100-300" {{ $mentee->omset == '100-300' ? 'selected' : '' }}>100 - 300 Juta</option>
                                <option value="300-500" {{ $mentee->omset == '300-500' ? 'selected' : '' }}>300 - 500 Juta</option>
                                <option value="500-1000" {{ $mentee->omset == '500-1000' ? 'selected' : '' }}>500 - 1 M</option>
                                <option value="1000-up" {{ $mentee->omset == '1000-up' ? 'selected' : '' }}>> 1 M</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Level</label>
                            <input type="text" id="level_text_{{ $mentee->id }}" class="form-control" readonly value="{{ $mentee->level }}">
                            <input type="hidden" name="level" id="level_{{ $mentee->id }}" value="{{ $mentee->level }}">
                        </div>
                        <div class="mb-3">
                            <label>WA</label>
                            <input type="text" name="wa" class="form-control" value="{{ $mentee->wa }}">
                        </div>
                        <div class="mb-3">
                            <label>Kota</label>
                            <input type="text" name="kota" class="form-control" value="{{ $mentee->kota }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
        <br>                              
    <form action="{{ route('mentees.destroy', $mentee->id) }}" method="POST" class="d-inline form-hapus">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm text-white">
            Hapus
        </button>
    </form>
</td>


                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Belum ada mentee</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>




    </div>
</div>

<!-- Modal Tambah Mentee -->
<!-- Modal Tambah Mentee -->
<div class="modal fade" id="modalTambahMentee" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('mentees.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Mentee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <!-- ✅ Omset & Level -->
                    <div class="mb-3">
                        <label>Omset</label>
                        <select id="omsetTambah" name="omset" class="form-control" required>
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
                        <input type="text" id="level_text_tambah" class="form-control" readonly>
                        <input type="hidden" name="level" id="level_tambah">
                    </div>


                    <div class="mb-3">
                        <label>WA</label>
                        <input type="text" name="wa" class="form-control">
                    </div>
                    
                    <!-- ✅ Grup -->
<div class="mb-3">
    <label for="grup_id">Grup</label>
    <select name="grup_id" id="grup_id" class="form-control">
        <option value="">-- Pilih Grup --</option>
        @foreach($grup as $g)
            <option value="{{ $g->id }}">{{ $g->nama_grup }}</option>
        @endforeach
    </select>
</div>
                    
                    
                         {{-- Provinsi --}}
                    <div class="form-group">
                        <label for="provinsi">Provinsi</label>
                        <select id="provinsi" class="form-control" name="provinsi_id" required>
                            <option value="">Pilih Provinsi</option>
                        </select>
                        <input type="hidden" name="provinsi_nama" id="provinsi_nama">
                    </div>

                    {{-- Kota --}}
                    <div class="form-group">
                        <label for="kota">Kota</label>
                        <select id="kota" class="form-control" name="kota_id" required>
                            <option value="">Pilih Kota</option>
                        </select>
                        <input type="hidden" name="kota_nama" id="kota_nama">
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
                </div>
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

// Untuk modal tambah
document.getElementById('omsetTambah').addEventListener('change', function() {
    let level = getLevel(this.value);
    document.getElementById('level_text_tambah').value = level;
    document.getElementById('level_tambah').value = level;
});
</script>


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
                    <!--<div class="mb-3">-->
                    <!--    <label>Deskripsi</label>-->
                    <!--    <textarea name="deskripsi" class="form-control"></textarea>-->
                    <!--</div>-->
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

<script> function getLevel(val) { switch (val) { case '0-100': return 'Start-Up 🚀'; case '100-300': return 'Stand-Up 💪'; case '300-500': return 'Step-Up 📈'; case '500-1000': return 'Grow-Up 🌱'; case '1000-up': return 'Scale-Up 🌍'; default: return ''; } } // Untuk modal tambah document.getElementById('omsetTambah').addEventListener('change', function() { let level = getLevel(this.value); document.getElementById('level_text_tambah').value = level; document.getElementById('level_tambah').value = level; }); // Untuk modal edit (dinamis banyak mentee) document.querySelectorAll('.omset-select').forEach(select => { select.addEventListener('change', function() { let id = this.dataset.target; let level = getLevel(this.value); document.getElementById('level_text_' + id).value = level; document.getElementById('level_' + id).value = level; }); }); </script>
