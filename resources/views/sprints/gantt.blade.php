@extends('layouts.dashboard')

@section('content')
<div class="d-flex align-items-center mb-4">
    <h2 class="mb-0">Tahap 3 Gantt Chart Sprint</h2>
    <div class="alert alert-success d-inline-block mb-0 py-2 px-3 fs-6 ms-3">
        Ini adalah progress sprint yang anda kerjakan
    </div>
</div>

@include('components.wizard')

<div class="d-flex gap-2 mb-3 flex-wrap">
    <button class="btn btn-sm btn-outline-primary" id="prevMonth">◀ Prev</button>
    <select id="monthSelect" class="form-select form-select-sm w-auto"></select>
    <select id="yearSelect" class="form-select form-select-sm w-auto"></select>
    <button class="btn btn-sm btn-outline-primary" id="nextMonth">Next ▶</button>
    <button class="btn btn-sm btn-outline-danger" id="todayBtn">📍 Hari Ini</button>
</div>

<div class="table-responsive">
    <table class="gantt-table w-100" id="ganttTable">
        <thead>
            <tr>
                <th style="width:40px">No</th>
                <th style="width:280px">Inisiatif</th>
                <th style="width:80px">Status</th>
                <th colspan="31" id="monthLabel"></th>
            </tr>
            <tr id="dayRow"><th colspan="4"></th></tr>
        </thead>
        <tbody id="ganttBody"></tbody>
    </table>
</div>

<div class="legend mt-3">
    <span><span class="legend-box" style="background: linear-gradient(135deg, #4ade80, #16a34a)"></span> Done</span>
    <span><span class="legend-box" style="background: linear-gradient(135deg, #fde68a, #facc15)"></span> Progress</span>
    <span><span class="legend-box" style="background: linear-gradient(135deg, #fca5a5, #dc2626)"></span> Overdue</span>
</div>

<div class="legend-note mt-2" style="font-size: 13px; color: #374151;">
    Jika inisiatif sudah dikerjakan, silakan klik tombol <strong>Done</strong> di kolom Status.
</div>

{{-- 🔔 Alert pertama kali membuat sprint --}}
<!--@if(isset($isFirstSprint) && $isFirstSprint)-->
<!--<div class="alert alert-success mt-3 pulse-alert text-center fw-bold shadow-sm">-->
<!--    💡 Anda baru pertama kali membuat sprint.<br>-->
<!--    Silakan Klik Tombol <strong>Simpan</strong> di pojok kanan bawah.-->
<!--</div>-->
<!--@endif-->

<style>
    /* Animasi alert berdenyut */
.pulse-alert {
    animation: pulseGlow 2s infinite;
    border-radius: 10px;
    font-size: 14px;
}
@keyframes pulseGlow {
    0% { box-shadow: 0 0 0 0 rgba(34,197,94, 0.5); }
    70% { box-shadow: 0 0 0 10px rgba(34,197,94, 0); }
    100% { box-shadow: 0 0 0 0 rgba(34,197,94, 0); }
}

</style>





@if(!isset($readonly) || !$readonly)
<button id="simpanSprintBtn"
    class="btn btn-success shadow-lg px-4 py-2 rounded-pill d-flex align-items-center gap-2"
    style="position: fixed; bottom: 20px; right: 20px; z-index: 999;">
    <i class="bi bi-archive-fill"></i> Simpan Sprint
</button>
@endif


<script>
document.addEventListener('DOMContentLoaded', function () {
    const simpanSprintBtn = document.getElementById('simpanSprintBtn');
    if (!simpanSprintBtn) return;

    simpanSprintBtn.addEventListener('click', function () {
        Swal.fire({
            title: 'Simpan Sprint?',
            text: "Anda yakin ingin mengarsipkan sprint ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#16a34a',
            cancelButtonColor: '#dc3545'
        }).then((result) => {
            if (!result.isConfirmed) return;

            Swal.fire({
                title: 'Menyimpan...',
                text: 'Mohon tunggu beberapa saat.',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            fetch("{{ route('sprints.archiveSprint') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                credentials: "same-origin" // penting agar cookie Auth dikirim
            })
            .then(res => res.json())
            .then(data => {
                Swal.close();

                if (data.success) {
                    Swal.fire({
                        title: 'Sprint Berhasil Diarsipkan ✅',
                        text: data.message || 'Sprint telah disimpan dan diarsipkan.',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 1800
                    }).then(() => {
                        // ✅ Redirect setelah berhasil
                 window.location.href = "{{ url('sprint') }}/" + response.sprint_id;

                    });
                } else {
                    Swal.fire('Gagal', data.message || 'Terjadi kesalahan.', 'error');
                }
            })
            .catch(err => {
                Swal.close();
                console.error('Fetch error:', err);
                Swal.fire('Error', 'Tidak dapat terhubung ke server.', 'error');
            });
        });
    });
});
</script>

@if(!$readonly)
<button id="btnBack" class="btn btn-outline-success back-btn">
    ← Kembali
</button>
@endif
@endsection

@push('styles')
<style>
body { font-family: 'Inter', sans-serif; font-size: 13px; }
.back-btn {
    position: fixed; bottom: 20px; left: 80px; border-radius: 50px;
    padding: 8px 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.25);
    z-index: 1000; background: linear-gradient(135deg, #4ade80, #16a34a);
    color: white; font-weight: 600; border: none; cursor: pointer;
    transition: transform 0.2s, box-shadow 0.2s;
}
.back-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,0.3); }

.gantt-table { border-collapse: collapse; width: 100%; font-size: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-radius: 8px; overflow: hidden; table-layout: fixed; }
.gantt-table th, .gantt-table td { border: 2px solid #000; padding: 4px; text-align: center; vertical-align: middle; position: relative; height: 32px; min-width: 28px; overflow: visible; }
.gantt-table th { background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff; font-weight: 700; text-shadow: 0 1px 2px rgba(0,0,0,0.5); padding: 6px 4px; border-bottom: 2px solid #1e40af; }
.gantt-table th.date-header { background: linear-gradient(135deg, #60a5fa, #3b82f6); color: #fff; font-weight: 600; text-shadow: 0 1px 1px rgba(0,0,0,0.2); border-bottom: 1px solid #2563eb; }
.gantt-table th.today { background: #2563eb !important; color: #fff !important; font-weight: bold; border-left: 2px solid #1e40af; border-right: 2px solid #1e40af; }

.gantt-bar { position: absolute; top: 4px; left: 0; height: calc(100% - 8px); border-radius: 6px; cursor: pointer; transition: transform 0.2s; box-shadow: 0 2px 6px rgba(0,0,0,0.15); z-index: 5; }
.gantt-bar.done { background: linear-gradient(135deg, #4ade80, #16a34a); }
.gantt-bar.progress { background: linear-gradient(135deg, #fde68a, #facc15); }
.gantt-bar.overdue { background: linear-gradient(135deg, #fca5a5, #dc2626); }

.legend { display: flex; gap: 15px; font-size: 13px; flex-wrap: wrap; }
.legend span { display: flex; align-items: center; gap: 6px; }
.legend-box { width: 20px; height: 14px; border-radius: 4px; display: inline-block; box-shadow: 0 2px 6px rgba(0,0,0,0.15); }
.gantt-table td.today-col { background-color: rgba(37, 99, 235, 0.15); box-shadow: 0 2px 6px rgba(0,0,0,0.15) inset; border-left: 2px solid #2563eb; border-right: 2px solid #2563eb; z-index: 1; }

.done-btn { background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; font-weight: 600; border: none; border-radius: 6px; padding: 4px 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.15); cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; }
.done-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.25); }
.done-btn:disabled { cursor: not-allowed; opacity: 0.6; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function(){
const tasks = @json($sprints ?? []);


    const readonly = @json($readonly);
    const monthNames = ["Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];

    let current = new Date();
    const monthLabel = document.getElementById('monthLabel');
    const dayRow = document.getElementById('dayRow');
    const ganttBody = document.getElementById('ganttBody');
    const monthSelect = document.getElementById('monthSelect');
    const yearSelect = document.getElementById('yearSelect');

    function parseDateLocal(dateStr){
        if(!dateStr) return null;
        dateStr = String(dateStr).trim();
        let m = dateStr.match(/^(\d{4})-(\d{1,2})-(\d{1,2})/);
        if(m) return new Date(parseInt(m[1],10), parseInt(m[2],10)-1, parseInt(m[3],10));
        m = dateStr.match(/^(\d{1,2})\/(\d{1,2})\/(\d{4})/);
        if(m) return new Date(parseInt(m[3],10), parseInt(m[2],10)-1, parseInt(m[1],10));
        return new Date(dateStr);
    }

    function render(){
        const y = current.getFullYear();
        const m = current.getMonth();
        monthSelect.value = m;
        yearSelect.value = y;

        monthLabel.innerText = monthNames[m]+" "+y;
        const daysInMonth = new Date(y,m+1,0).getDate();

        dayRow.innerHTML = '<th colspan="3"></th>';
        for(let d=1; d<=daysInMonth; d++){
            const th = document.createElement('th');
            th.innerText=d;
            th.classList.add('date-header');
            const today = new Date();
            if(d===today.getDate() && m===today.getMonth() && y===today.getFullYear()){
                th.classList.add('today');
            }
            dayRow.appendChild(th);
        }

        ganttBody.innerHTML='';

        const filtered = tasks.filter(t=>{
            const mul = parseDateLocal(t.mulai);
            const sel = parseDateLocal(t.selesai);
            if(!mul || !sel) return false;
            const monthStart = new Date(y,m,1);
            const monthEnd = new Date(y,m+1,0);
            return (mul <= monthEnd && sel >= monthStart);
        });

        filtered.forEach((t,i)=>{
            const tr=document.createElement('tr');
            tr.innerHTML = `
                <td>${i+1}</td>
                <td class="text-start">${t.inisiatif}</td>
                <td>
                  ${ t.progress>=100 
                      ? '<span class="badge bg-success">✔ Done</span>'
                      : (readonly
                          ? '<button class="btn done-btn btn-sm" disabled>Done</button>'
                          : `<form method="POST" action="/sprints/${t.id}/done" style="display:inline">
                               @csrf
                               <button type="submit" class="btn done-btn btn-sm">Done</button>
                             </form>`)
                  }
                </td>
            `;

            for(let d=1; d<=daysInMonth; d++){
                const today = new Date();
                const isToday = (d===today.getDate() && m===today.getMonth() && y===today.getFullYear());
                tr.innerHTML += `<td class="${isToday ? 'today-col' : ''}"></td>`;
            }

            ganttBody.appendChild(tr);

            const mulai = parseDateLocal(t.mulai);
            const selesai = parseDateLocal(t.selesai);
            if(!mulai || !selesai) return;

            const start = Math.max(1, (mulai.getFullYear()===y && mulai.getMonth()===m ? mulai.getDate() : 1));
            const end = Math.min(daysInMonth, (selesai.getFullYear()===y && selesai.getMonth()===m ? selesai.getDate() : daysInMonth));

            const startCell = tr.children[start + 2];
            if(startCell){
                const div = document.createElement('div');
                div.className = 'gantt-bar ' + (t.progress>=100 ? 'done' : (t.status==='overdue' ? 'overdue' : 'progress'));
                div.style.width = `${Math.max(1,end-start+1)*(startCell.offsetWidth||28)}px`;
                div.title = `Mulai: ${t.mulai}\nSelesai: ${t.selesai}\nProgress: ${t.progress || 0}%`;

                if(readonly){
                    div.style.pointerEvents = 'none';
                    div.style.cursor = 'not-allowed';
                }

                startCell.style.position = 'relative';
                startCell.appendChild(div);
            }
        });

        const today = new Date();
        if(today.getMonth()===m && today.getFullYear()===y){
            const todayIndex = today.getDate();
            [...ganttBody.querySelectorAll("tr")].forEach(tr=>{
                const td = tr.children[todayIndex+2];
                if(td) td.classList.add("today-col");
            });
        }
    }

    document.getElementById('prevMonth').onclick=()=>{current.setMonth(current.getMonth()-1); render();}
    document.getElementById('nextMonth').onclick=()=>{current.setMonth(current.getMonth()+1); render();}
    document.getElementById('todayBtn').onclick=()=>{current=new Date(); render();}
    monthSelect.onchange=()=>{current.setMonth(parseInt(monthSelect.value,10)); render();}
    yearSelect.onchange=()=>{current.setFullYear(parseInt(yearSelect.value,10)); render();}

    render();

    // Tombol Simpan Sprint hanya untuk owner
//     if(!readonly){
//         const simpanSprintBtn = document.getElementById('simpanSprintBtn');
//         simpanSprintBtn.addEventListener('click', function(){
//             Swal.fire({
//                 title: 'Simpan Sprint?',
//                 text: "Anda Sudah Yakin untuk Simpan Sprint? .",
//                 icon: 'warning', 
//                 showCancelButton: true, 
//                 confirmButtonColor: '#16a34a',
//                 cancelButtonColor: '#dc3545',
//                 confirmButtonText: 'Ya, Simpan'
//             }).then((result)=>{
//                 if(result.isConfirmed){
//                     fetch("{{ route('sprints.archiveSprint') }}", {
//                         method: "POST",
//                         headers: {
//                             "Content-Type": "application/json",
//                             "X-CSRF-TOKEN": "{{ csrf_token() }}"
//                         },
//                         body: JSON.stringify({})
//                     })
//                     .then(res => res.json())
//                     .then(data => {
//                         if(data.success){
//                          Swal.fire({
//     title: 'Sprint Berhasil Disimpan! 🎉',
//   text: data.sprint_number ? `Anda akan diarahkan ke Sprint ${data.sprint_number}.` : '',

//     icon: 'success',
//     showConfirmButton: false,
//     timer: 1500
// }).then(() => {
//     // ✅ Redirect langsung ke sprint gantt
//   window.location.href = "/coach/dashboard";
// });

//                         } else {
//                             Swal.fire('Gagal', data.message, 'error');
//                         }
//                     })
//                     .catch(err=>{
//                         Swal.fire('Error','Terjadi kesalahan saat simpan sprint!','error');
//                     });
//                 }
//             });
//         });
//     }









    // Tombol kembali hanya untuk owner
    if(!readonly){
        document.getElementById('btnBack').addEventListener('click', function(){
            Swal.fire({
                title: 'Kembali ke Sprint?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Kembali'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "/sprints";
                }
            });
        });
    }

    // Load sidebar sprint
    async function loadSidebarSprints() {
        try {
            const res = await fetch("{{ route('sprints.sidebar') }}");
            const sprints = await res.json();
            const container = document.getElementById("sprintLinks");
            container.innerHTML = "";
            sprints.forEach(s => {
                const link = document.createElement("a");
                link.href = `/sprints/gantt?sprint=${s.id}`;
                link.className = "nav-link";
                link.innerHTML = `<i class="bi bi-kanban"></i> Sprint ${s.id}`;
                container.appendChild(link);
            });
        } catch (err) {
            console.error("Gagal load sidebar sprints", err);
        }
    }

    // Panggil saat halaman load
    loadSidebarSprints();
});
</script>
@endpush
