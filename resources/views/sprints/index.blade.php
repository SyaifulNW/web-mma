@extends('layouts.dashboard')

@section('content')
<div class="container">

    {{-- Header --}}
    <div class="d-flex align-items-center mb-4 flex-wrap gap-3">
        <h2 class="mb-0 fw-bold">
            Tahap 2 — Pilih Inisiatif
        </h2>
    </div>

    {{-- Wizard Navigasi Tahapan --}}
    @include('components.wizard')

    {{-- Search --}}
    <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
        <div style="min-width:250px;flex:1;">
            <input type="text" id="searchInisiatif" class="form-control form-control-sm"
                placeholder="🔍 Cari inisiatif...">
        </div>
    </div>

{{-- Jika ada sprint --}}
@if($sprints->isNotEmpty())
 @forelse (
    $sprints
        ->filter(fn($s) => $s->is_archived === 'no') // ✅ hanya tampil sprint aktif
        ->groupBy('sprint_number') 
    as $sprintNumber => $groupedSprints
)

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
         <div>
    🚀 <strong>Sprint {{ $sprintNumber }}</strong>
    <span class="badge bg-light text-dark ms-2">{{ $groupedSprints->count() }} Inisiatif</span>

    {{-- 🔹 Tambahkan badge jika sprint diarsipkan --}}
    @if($groupedSprints->first()->is_archived === 'yes')
        <span class="badge bg-secondary ms-2">
            📦 Archived (Sprint {{ $sprintNumber }})
        </span>
    @endif
</div>

            </div>

            <div class="card-body">
                <div class="alert alert-success mb-0 py-2 px-3 fs-6">
                <strong> Pilih inisiatif yang akan Anda kerjakan dengan menentukan tanggal 
                    (maksimal 20 inisiatif per sprint)</strong>   
                </div>

                {{-- Progress Bar --}}
                <div class="mb-3">
                    <label class="fw-semibold small text-dark">Inisiatif dipilih</label>
                    <div class="progress" style="height: 22px;">
                        <div class="progress-bar bg-success fw-bold sprint-progress"
                            data-sprint="{{ $sprintNumber }}"
                            style="width: 0%;">
                            0 / 20
                        </div>
                    </div>
                    <div class="alert alert-danger mt-2 d-none py-1 px-2 mb-0 small sprint-alert"
                        data-sprint="{{ $sprintNumber }}">
                        ⚠️ Maksimal 20 inisiatif dalam sprint ini
                    </div>
                </div>

     {{-- Tabel Inisiatif --}}
<div class="table-responsive">
    <table class="table table-bordered align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th style="width:50px;">No</th>
                <th>Inisiatif</th>
                <th style="width:180px;">Mulai</th>
                <th style="width:180px;">Selesai</th>
            </tr>
        </thead>
        <tbody>
            @php
                // Group by task
                $tasksGrouped = $groupedSprints->groupBy(function($sprint) {
                    return optional(optional($sprint->inisiatif)->task)->id ?? 0;
                });

                // 🔸 Pisahkan task aktif & non-aktif
                $activeTasks = collect();
                $inactiveTasks = collect();

                foreach ($tasksGrouped as $taskId => $taskGroup) {
                    // Jika minimal 1 inisiatif dalam task punya tanggal mulai & selesai → dianggap aktif
                    $hasActive = $taskGroup->contains(fn($s) => $s->mulai && $s->selesai);
                    if ($hasActive) {
                        $activeTasks[$taskId] = $taskGroup;
                    } else {
                        $inactiveTasks[$taskId] = $taskGroup;
                    }
                }

                // 🔸 Gabungkan aktif di atas
                $orderedTasks = $activeTasks->merge($inactiveTasks);
            @endphp

            @foreach ($orderedTasks as $taskId => $taskGroup)
                {{-- HEADER TASK --}}
                <tr class="table-info">
                    <td colspan="4" class="fw-bold text-primary">
                        {{ optional(optional($taskGroup->first()->inisiatif)->task)->judul ?? 'Task Tidak Dikenal' }}
                        @if($taskGroup->contains(fn($s) => $s->mulai && $s->selesai))
                            <span class="badge bg-success ms-2">Aktif</span>
                        @endif
                    </td>
                </tr>

                {{-- DAFTAR INISIATIF --}}
                @foreach ($taskGroup->sortByDesc(fn($s) => ($s->mulai && $s->selesai) ? 1 : 0) as $index => $sprint)
                    <tr data-id="{{ $sprint->id }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            {{ optional($sprint->inisiatif)->judul ?? '-' }}

                            @if($sprint->is_archived === 'yes')
                                <span class="badge bg-success ms-2">
                                    ✅ Done — Sprint {{ $sprint->sprint_number }}
                                </span>
                            @elseif(!empty($sprint->mulai) && !empty($sprint->selesai))
                                <span class="badge bg-primary ms-2">Aktif</span>
                            @endif
                        </td>
                        <td>
                            <input type="date" name="mulai"
                                class="form-control form-control-sm sprint-update"
                                data-id="{{ $sprint->id }}"
                                value="{{ $sprint->mulai ? \Carbon\Carbon::parse($sprint->mulai)->format('Y-m-d') : '' }}">
                        </td>
                        <td>
                            <input type="date" name="selesai"
                                class="form-control form-control-sm sprint-update"
                                data-id="{{ $sprint->id }}"
                                value="{{ $sprint->selesai ? \Carbon\Carbon::parse($sprint->selesai)->format('Y-m-d') : '' }}">
                        </td>
                    </tr>
                @endforeach
            @endforeach

            {{-- Tambah inisiatif --}}
            <tr class="bg-light">
                <td colspan="5">
                    <form class="d-flex flex-wrap gap-2 tambah-inisiatif-form"
                        data-sprint="{{ $sprintNumber }}">
                        <input type="text" name="judul"
                            class="form-control form-control-sm flex-grow-1"
                            placeholder="➕ Tambah inisiatif baru...">
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="bi bi-plus-circle"></i> Tambah
                        </button>
                    </form>
                </td>
            </tr>
        </tbody>
    </table>
</div>

            </div>
        </div>
    @empty
        <p class="text-center text-muted py-4">Tidak ada sprint ditemukan</p>
    @endforelse
@else
    <div class="alert alert-warning text-center">
        Belum ada sprint yang dibuat. Silakan buat sprint terlebih dahulu.
    </div>
@endif

</div>

<script>
    // === PROGRESS PER SPRINT (task aktif dihitung dulu) ===
function updateProgressPerSprint() {
    document.querySelectorAll(".card").forEach(card => {
        const sprintNumber = card.querySelector(".sprint-progress")?.dataset.sprint;
        const rows = Array.from(card.querySelectorAll("tbody tr[data-id]"));
        const progressBar = card.querySelector(`.sprint-progress[data-sprint="${sprintNumber}"]`);
        const alertBox = card.querySelector(`.sprint-alert[data-sprint="${sprintNumber}"]`);

        if (!progressBar) return;
        const max = 20;
        let filled = 0;

        // Hitung task yang aktif dulu
        const activeRows = rows.filter(row => {
            const mulai = row.querySelector("input[name='mulai']")?.value;
            const selesai = row.querySelector("input[name='selesai']")?.value;
            return mulai && selesai;
        });

        filled = activeRows.length;

        // Hitung sisa task yang belum aktif (optional, bisa dicampur atau dihitung khusus)
        // const inactiveRows = rows.filter(r => !activeRows.includes(r));
        // filled += inactiveRows.filter(r => r.querySelector("input[name='mulai']").value && r.querySelector("input[name='selesai']").value).length;

        const percent = Math.min((filled / max) * 100, 100);
        progressBar.style.width = percent + "%";
        progressBar.textContent = `${filled} / ${max}`;

        if (filled > max) {
            alertBox?.classList.remove("d-none");
            progressBar.classList.remove("bg-success");
            progressBar.classList.add("bg-danger");
        } else {
            alertBox?.classList.add("d-none");
            progressBar.classList.add("bg-success");
            progressBar.classList.remove("bg-danger");
        }
    });
}
updateProgressPerSprint();

</script>


{{-- Tombol Simpan Sprint di kanan bawah --}}
@if($sprints->isNotEmpty())
    <button id="btnSimpanSprint" 
       class="btn btn-success shadow-lg px-4 py-2 rounded-pill d-flex align-items-center gap-2"
        style="position: fixed; bottom: 10px; right: 20px; z-index: 999;">
        Next
    </button>
@endif

<script>
document.addEventListener("DOMContentLoaded", function() {
    const btnSimpanSprint = document.getElementById("btnSimpanSprint");
    const token = document.querySelector('meta[name="csrf-token"]').content;

    if (btnSimpanSprint) {
        btnSimpanSprint.addEventListener("click", () => {
            Swal.fire({
                title: 'Simpan Inisiatif ke Sprint Baru?',
                text: "Hanya inisiatif aktif (yang sudah memiliki tanggal mulai) akan dimasukkan ke Sprint berikutnya.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Simpan Sekarang',
                confirmButtonColor: '#16a34a',
                cancelButtonColor: '#dc3545'
            }).then((result) => {
                if (!result.isConfirmed) return;

                // Tampilkan loading
                Swal.fire({
                    title: 'Menyimpan Sprint...',
                    text: 'Mohon tunggu beberapa saat',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                fetch("{{ route('sprints.archive') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": token
                    },
                    body: JSON.stringify({})
                })
                .then(res => res.json())
       .then(data => {
    Swal.close(); // tutup loading

// 🟡 Jika skip_save true → langsung arahkan ke Gantt Chart
if (data.success && data.skip_save) {
    Swal.fire({
        title: 'Menuju Gantt Chart...',
        icon: 'info',
        timer: 1500, // ⏳ 1.5 detik
        timerProgressBar: true,
        showConfirmButton: false,
        allowOutsideClick: false,
        allowEscapeKey: false
    }).then(() => {
        window.location.href = `/sprints/gantt?sprint=${data.sprint_number}`;
    });
    return;
}


    // ✅ Jika berhasil simpan sprint
    if (data.success) {
        Swal.fire({
            title: 'Sprint Disimpan ✅',
            html: `
                <p>Sprint <b>#${data.sprint_number}</b> berhasil dibuat.</p>
                <p>${data.count ?? 0} inisiatif aktif dimasukkan ke dalam Ganchart.</p>
            `,
            icon: 'success',
            confirmButtonText: 'Lihat Gantt Chart',
            confirmButtonColor: '#16a34a'
        }).then(() => {
            window.location.href = `/sprints/gantt?sprint=${data.sprint_number}`;
        });
    } else {
        // ❌ Jika gagal
        Swal.fire({
            title: 'Gagal Menyimpan',
            text: data.message || 'Terjadi kesalahan saat menyimpan sprint.',
            icon: 'error',
            confirmButtonColor: '#dc3545'
        });
    }
})

                .catch(err => {
                    Swal.close();
                    console.error(err);
                    Swal.fire('Error', 'Tidak dapat terhubung ke server.', 'error');
                });
            });
        });
    }
});
</script>



{{-- Tombol Kembali --}}
<button id="btnKembali" class="btn btn-success shadow-lg px-4 py-2 rounded-pill d-flex align-items-center gap-2"
    style="position:fixed;bottom:20px;left:240px;z-index:1050;">
    <i class="bi bi-arrow-left-circle"></i> Kembali
</button>

@endsection

<style>
    .changed-date {
        background-color: #dbeafe !important;
        border-color: #3b82f6 !important;
        transition: background-color 0.3s, border-color 0.3s;
    }
    .table-info {
        background-color: #e0f2fe !important;
    }
    
    .badge.bg-secondary {
    background-color: #6c757d !important;
    color: #fff;
    font-weight: 600;
    
    .badge.bg-success {
    background-color: #16a34a !important;
    color: #fff;
    font-weight: 600;
}
.badge.bg-primary {
    background-color: #0d6efd !important;
    color: #fff;
}
.badge.bg-secondary {
    background-color: #6c757d !important;
    color: #fff;
}

}

</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const token = "{{ csrf_token() }}";
    const btnKembali = document.getElementById("btnKembali");

    // === PROGRESS PER SPRINT ===
    function updateProgressPerSprint() {
        document.querySelectorAll(".card").forEach(card => {
            const sprintNumber = card.querySelector(".sprint-progress")?.dataset.sprint;
            const rows = card.querySelectorAll("tbody tr[data-id]");
            const progressBar = card.querySelector(`.sprint-progress[data-sprint="${sprintNumber}"]`);
            const alertBox = card.querySelector(`.sprint-alert[data-sprint="${sprintNumber}"]`);

            if (!progressBar) return;
            const max = 20;
            let filled = 0;

            rows.forEach(row => {
                const mulai = row.querySelector("input[name='mulai']")?.value;
                const selesai = row.querySelector("input[name='selesai']")?.value;
                if (mulai && selesai) filled++;
            });

            const percent = Math.min((filled / max) * 100, 100);
            progressBar.style.width = percent + "%";
            progressBar.textContent = `${filled} / ${max}`;

            if (filled > max) {
                alertBox?.classList.remove("d-none");
                progressBar.classList.remove("bg-success");
                progressBar.classList.add("bg-danger");
            } else {
                alertBox?.classList.add("d-none");
                progressBar.classList.add("bg-success");
                progressBar.classList.remove("bg-danger");
            }
        });
    }
    updateProgressPerSprint();

    // === FILTER SEARCH ===
    const searchInput = document.getElementById("searchInisiatif");
    if (searchInput) {
        searchInput.addEventListener("keyup", function() {
            const query = this.value.toLowerCase();
            document.querySelectorAll("tbody tr[data-id]").forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(query) ? "" : "none";
            });
        });
    }

    // === VALIDASI TANGGAL ===
    const today = new Date().toISOString().split("T")[0];
    document.querySelectorAll("input[name='mulai']").forEach(input => {
        input.setAttribute("min", today);
        input.addEventListener("change", () => {
            const selesai = input.closest("tr").querySelector("input[name='selesai']");
            if (selesai) {
                selesai.setAttribute("min", input.value);
                if (selesai.value && selesai.value < input.value) selesai.value = input.value;
            }
            updateProgressPerSprint();
        });
    });
    document.querySelectorAll("input[name='selesai']").forEach(input => {
        input.setAttribute("min", today);
        input.addEventListener("change", updateProgressPerSprint);
    });

    // === AUTO SAVE (PUT) ===
    document.querySelectorAll(".sprint-update").forEach(el => {
        el.addEventListener("change", async e => {
            const input = e.target;
            const sprintId = input.dataset.id;
            const field = input.name;
            const value = input.value;
            input.classList.add("changed-date");

            try {
                await fetch(`/sprints/${sprintId}`, {
                    method: "PUT",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": token
                    },
                    body: JSON.stringify({ [field]: value })
                });
            } catch (err) {
                Swal.fire("Error", "Terjadi kesalahan saat menyimpan", "error");
            }
        });
    });

    // === TOMBOL KEMBALI ===
    btnKembali.addEventListener("click", () => {
        Swal.fire({
            title: "Kembali ke menu Pilih Task?",
            text: "Anda bisa menambah task baru di sana",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Ya, kembali",
            cancelButtonText: "Batal"
        }).then(result => {
            if (result.isConfirmed) {
                window.location.href = "/task";
            }
        });
    });

    // === SEMBUNYIKAN SPRINT LAMA ===
    const lastSprintNumber = parseInt("{{ $sprints->max('sprint_number') ?? 0 }}");
    document.querySelectorAll(".card").forEach(card => {
        const sprintNumber = parseInt(card.querySelector(".sprint-progress")?.dataset.sprint);
        if (sprintNumber < lastSprintNumber) {
            card.style.display = "none";
        }
    });

   // === TAMBAH INISIATIF BARU ===
document.querySelectorAll(".tambah-inisiatif-form").forEach(form => {
    form.addEventListener("submit", async e => {
        e.preventDefault();

        const judul = form.querySelector("input[name='judul']").value.trim();
        if (!judul) return;

        try {
            const res = await fetch(`/inisiatif`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": token
                },
                body: JSON.stringify({ judul })
            });

            const data = await res.json();
            if (data.success) {
                Swal.fire({
                    icon: "success",
                    title: "Inisiatif ditambahkan!",
                    timer: 1200,
                    showConfirmButton: false
                }).then(() => location.reload());
            } else {
                Swal.fire("Error", data.message || "Gagal menambah inisiatif", "error");
            }
        } catch (err) {
            Swal.fire("Error", "Gagal menambah inisiatif", "error");
        }
    });
});

 
});
</script>

<script>
  function confirmLogout() {
    Swal.fire({
      title: 'Yakin ingin logout?',
      text: "Kamu akan keluar dari sesi saat ini.",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#6c757d',
      confirmButtonText: 'Ya, Logout',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('logout-form').submit();
      }
    });
  }
</script>


@endpush
