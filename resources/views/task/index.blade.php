@extends('layouts.dashboard')

@section('content')

<style>
/* 🔹 Hilangkan centang biru default tapi tetap bisa diklik */
.task-item .form-check-input {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    width: 18px;
    height: 18px;
    border: 2px solid #ccc;
    border-radius: 4px;
    cursor: pointer;
    background-color: #fff;
    transition: 0.2s ease;
}

/* 🔹 Efek hover */
.task-item .form-check-input:hover {
    border-color: #0d6efd;
    background-color: #f8f9fa;
}

/* 🔹 Saat dicentang — ubah warna, tapi tanpa centang biru */
.task-item .form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

/* 🔹 Hilangkan semua ikon centang hijau kecil yang muncul di badge sukses */
.badge.bg-success i.bi-check,
.badge.bg-success {
    display: none !important;
}

/* 🔹 Tambahan interaksi visual task */
.task-item.active-task {
    background-color: transparent !important;
    border-left: none;
}

.task-item:hover {
    background-color: #e6f0ff;
    border-color: #0d6efd;
    cursor: pointer;
}

#btnSimpan:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 14px rgba(0, 128, 0, 0.4);
}
</style>


<!-- ✅ Tahap 1 & Alert Hijau Rata Kiri -->
<div class="d-flex align-items-center mb-4">
    <h2 class="mb-0 me-3">Tahap 1</h2>
    <div class="alert alert-success text-center shadow-sm rounded-pill py-2 px-3 mb-0 d-inline-flex align-items-center">
        <i class="bi bi-info-circle me-2"></i>
      <strong>1. Pilih task project yang akan di Improvement !</strong>  
    </div>
</div>

@include('components.wizard')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<!-- 🔍 Search Global -->
<div class="d-flex justify-content-between align-items-center mb-3" style="max-width: 700px; margin: auto;">
    <div class="input-group">
        <input type="text" id="globalSearch" class="form-control" placeholder="Cari task...">
        <button class="btn btn-primary" type="button" id="searchBtn">
            <span id="searchIcon"><i class="bi bi-search"></i></span>
            <span id="searchSpinner" class="spinner-border spinner-border-sm d-none"></span>
        </button>
    </div>
</div>

<!-- 📋 List Materi & Task -->
<div id="materiContainer">
    <h4 class="text-primary fw-bold mt-4 mb-3"><i class="bi bi-globe2 me-2"></i>Materi Utama (Global)</h4>
    @foreach ($materi->whereNull('created_by') as $m)
        @include('components.materi-card', ['m' => $m])
    @endforeach

    <h4 class="text-success fw-bold mt-5 mb-3"><i class="bi bi-person-circle me-2"></i>Materi Buatan Saya</h4>
    @foreach ($materi->where('created_by', Auth::id()) as $m)
        @include('components.materi-card', ['m' => $m])
    @endforeach
</div>

@if($m->tasks->isEmpty() || $m->tasks->every(fn($t) => $t->inisiatifs->isEmpty()))
    <div class="alert alert-warning small mt-2">
        Semua inisiatif di materi ini sudah digunakan dalam sprint sebelumnya.
    </div>
@endif


<!-- 🧩 Tombol Tambah -->
<div class="text-end mt-4">
    <button class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#addContentModal">
        <i class="bi bi-plus-circle me-2"></i> Tambah Materi / Task / Inisiatif
    </button>
</div>

<!-- 🔽 Hasil pencarian -->
<div id="searchResults" class="row d-none"></div>

<!-- ✅ Floating Button Simpan -->
<button id="btnSimpan" 
        class="btn btn-success d-none shadow-lg px-4 py-2 rounded-pill d-flex align-items-center gap-2"
        style="position: fixed; bottom: 20px; right: 20px; z-index: 1050;">
    <span>Next</span>
    <i class="bi bi-arrow-right"></i>
</button>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const btnSimpan = document.getElementById("btnSimpan");
    const searchResults = document.getElementById("searchResults");
    const materiContainer = document.getElementById("materiContainer");

    // --- Event delegation untuk toggle panah (chevron) ---
    // Tombol toggle harus memiliki class .toggle-btn dan data-target="#idTarget"
    document.body.addEventListener('click', function(e) {
        const toggle = e.target.closest('.toggle-btn');
        if (!toggle) return;

        const targetSelector = toggle.dataset.target;
        if (!targetSelector) return;

        const target = document.querySelector(targetSelector);
        const icon = toggle.querySelector('i');

        if (!target) return;

        // toggle view
        const isHidden = target.classList.contains('d-none');
        if (isHidden) {
            target.classList.remove('d-none');
            if (icon) {
                icon.classList.remove('bi-chevron-down');
                icon.classList.add('bi-chevron-up');
            }
        } else {
            target.classList.add('d-none');
            if (icon) {
                icon.classList.remove('bi-chevron-up');
                icon.classList.add('bi-chevron-down');
            }
        }
    });


    // --- Menangani checkbox (show/hide Next) menggunakan event delegation juga ---
    document.body.addEventListener('change', function(e) {
        const cb = e.target;
        if (cb && cb.classList && cb.classList.contains('task-check')) {
            updateNextButton();
        }
    });

    // Pastikan Next visibility saat load (jika ada)
    updateNextButton();

    function updateNextButton() {
        const anyChecked = document.querySelectorAll(".task-check:checked").length > 0;
        if (anyChecked) {
            btnSimpan.classList.remove("d-none");
        } else {
            btnSimpan.classList.add("d-none");
        }
    }

    // --- Search related functions (tetap bekerja) ---
    document.getElementById("searchBtn").addEventListener("click", doSearch);
    document.getElementById("globalSearch").addEventListener("keypress", function(e) {
        if (e.key === "Enter") {
            e.preventDefault();
            doSearch();
        }
    });

    function doSearch() {
        const input = document.getElementById("globalSearch");
        const keyword = input.value.toLowerCase().trim();

        const spinner = document.getElementById("searchSpinner");
        const icon = document.getElementById("searchIcon");

        spinner.classList.remove("d-none");
        icon.classList.add("d-none");

        filterAllTasks(keyword);

        setTimeout(() => {
            spinner.classList.add("d-none");
            icon.classList.remove("d-none");
        }, 350);
    }

    function filterAllTasks(keyword) {
        const searchResults = document.getElementById("searchResults");
        searchResults.innerHTML = "";

        if (keyword === "") {
            materiContainer.classList.remove("d-none");
            searchResults.classList.add("d-none");
            return;
        }

        materiContainer.classList.add("d-none");
        searchResults.classList.remove("d-none");

        // cari semua checkbox (asumsikan ada atribut data-title pada checkbox)
        const items = document.querySelectorAll('.task-check');
        let found = false;

        items.forEach(cb => {
            const title = (cb.getAttribute("data-title") || "").toLowerCase();
            if (title.includes(keyword)) {
                const parent = cb.closest(".list-group-item");
                if (parent) {
                    const clone = parent.cloneNode(true);
                    // Pastikan cloned checkbox tidak membawa event state yang aneh
                    const clonedCb = clone.querySelector('.task-check');
                    if (clonedCb) clonedCb.checked = false;
                    searchResults.appendChild(clone);
                    found = true;
                }
            }
        });

        if (!found) {
            searchResults.innerHTML = `<div class="col-12 text-center text-muted">Tidak ada hasil ditemukan</div>`;
        }
    }

// --- Next button behavior: kirim & redirect ---
btnSimpan.addEventListener("click", async function () {
    const selected = Array.from(document.querySelectorAll(".task-check:checked")).map(c => parseInt(c.value));

    try {
        const res = await fetch("{{ route('sprints.store') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ tasks: selected })
        });

        const data = await res.json();
        if (data.success) {
            // 🆕 Langsung redirect ke sprint baru pakai sprint_number dari response
          window.location.href = "{{ route('sprints.index') }}" + '?hide_active=1&sprint_number=' + data.sprint_number;

        } else {
            alert(data.message || "Gagal menyimpan sprint.");
        }
    } catch (err) {
        console.error(err);
        alert("Tidak bisa terhubung ke server.");
    }
});


});
</script>
@endpush


<style>
/* 🔸 Hilangkan efek centang & warna aktif */
.task-item.active-task {
    background-color: transparent !important;
    border-left: none;
}

.task-item .form-check-input {
    width: 16px;
    height: 16px;
}

/* 🔸 Hover tetap ada agar interaktif */
.task-item:hover {
    background-color: #e6f0ff;
    border-color: #0d6efd;
    cursor: pointer;
}

#btnSimpan:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 14px rgba(0, 128, 0, 0.4);
}
</style>

@endsection
