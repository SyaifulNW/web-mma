{{-- resources/views/sprints/gantt_embed.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gantt Sprint</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            font-size: 13px;
            margin: 0;
            padding: 15px;
            background: #fff;
        }
        .gantt-table th, .gantt-table td {
            border: 2px solid #000;
            padding: 4px;
            text-align: center;
            vertical-align: middle;
            position: relative;
            height: 32px;
            min-width: 28px;
            overflow: visible;
        }
        .gantt-table {
            border-collapse: collapse;
            width: 100%;
            font-size: 12px;
            border-radius: 8px;
            overflow: hidden;
            table-layout: fixed;
        }
        .gantt-bar {
            position: absolute;
            top: 4px;
            left: 0;
            height: calc(100% - 8px);
            border-radius: 6px;
            z-index: 5;
        }
        .gantt-bar.done { background: linear-gradient(135deg, #4ade80, #16a34a); }
        .gantt-bar.progress { background: linear-gradient(135deg, #fde68a, #facc15); }
        .gantt-bar.overdue { background: linear-gradient(135deg, #fca5a5, #dc2626); }

        /* Legend */
        .legend {
            display: flex;
            gap: 15px;
            font-size: 13px;
            flex-wrap: wrap;
            margin-top: 12px;
        }
        .legend span { display: flex; align-items: center; gap: 6px; }
        .legend-box {
            width: 20px;
            height: 14px;
            border-radius: 4px;
            display: inline-block;
        }
        .today-col {
            background-color: rgba(37, 99, 235, 0.15);
        }
    </style>
</head>
<body>

    <h5 class="mb-3">📊 Gantt Sprint - {{ $mentee->name ?? 'Mentee' }}</h5>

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

    <div class="legend">
        <span><span class="legend-box" style="background:linear-gradient(135deg,#4ade80,#16a34a)"></span> Done</span>
        <span><span class="legend-box" style="background:linear-gradient(135deg,#fde68a,#facc15)"></span> Progress</span>
        <span><span class="legend-box" style="background:linear-gradient(135deg,#fca5a5,#dc2626)"></span> Overdue</span>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function(){
        const tasks = @json($sprints);
        const monthNames = ["Januari","Februari","Maret","April","Mei","Juni","Juli",
            "Agustus","September","Oktober","November","Desember"];

        let current = new Date();
        const monthLabel = document.getElementById('monthLabel');
        const dayRow = document.getElementById('dayRow');
        const ganttBody = document.getElementById('ganttBody');
        const monthSelect = document.getElementById('monthSelect');
        const yearSelect = document.getElementById('yearSelect');

        function parseDateLocal(dateStr){
            if(!dateStr) return null;
            let m = String(dateStr).match(/^(\d{4})-(\d{1,2})-(\d{1,2})/);
            if(m) return new Date(parseInt(m[1]), parseInt(m[2])-1, parseInt(m[3]));
            return new Date(dateStr);
        }

        for(let m=0;m<12;m++){ let o=document.createElement('option');o.value=m;o.text=monthNames[m];monthSelect.add(o);}
        for(let y=current.getFullYear()-2;y<=current.getFullYear()+2;y++){let o=document.createElement('option');o.value=y;o.text=y;yearSelect.add(o);}

        function render(){
            const y=current.getFullYear();
            const m=current.getMonth();
            monthSelect.value=m;
            yearSelect.value=y;
            monthLabel.innerText = monthNames[m]+" "+y;
            const daysInMonth = new Date(y,m+1,0).getDate();

            dayRow.innerHTML='<th colspan="3"></th>';
            for(let d=1;d<=daysInMonth;d++){
                const th=document.createElement('th'); th.innerText=d;
                if(d===new Date().getDate() && m===new Date().getMonth() && y===new Date().getFullYear()){
                    th.classList.add("today-col");
                }
                dayRow.appendChild(th);
            }

            ganttBody.innerHTML='';
            const filtered = tasks.filter(t=>{
                const mul=parseDateLocal(t.mulai), sel=parseDateLocal(t.selesai);
                if(!mul||!sel) return false;
                return (mul <= new Date(y,m+1,0) && sel >= new Date(y,m,1));
            });

            filtered.forEach((t,i)=>{
                const tr=document.createElement('tr');
                tr.innerHTML=`<td>${i+1}</td><td class="text-start">${t.inisiatif}</td>
                    <td>${t.progress>=100 ? '<span class="badge bg-success">✔ Done</span>' : '<span class="badge bg-warning">On Progress</span>'}</td>`;
                for(let d=1;d<=daysInMonth;d++) tr.innerHTML += `<td></td>`;
                ganttBody.appendChild(tr);

                const mulai=parseDateLocal(t.mulai), selesai=parseDateLocal(t.selesai);
                if(!mulai||!selesai) return;
                const start=Math.max(1,(mulai.getMonth()===m&&mulai.getFullYear()===y)?mulai.getDate():1);
                const end=Math.min(daysInMonth,(selesai.getMonth()===m&&selesai.getFullYear()===y)?selesai.getDate():daysInMonth);
                const startCell=tr.children[start+2];
                if(startCell){
                    const div=document.createElement('div');
                    div.className='gantt-bar '+(t.progress>=100?'done':(t.status==='overdue'?'overdue':'progress'));
                    div.style.width=`${(end-start+1)*28}px`;
                    startCell.appendChild(div);
                }
            });
        }

        document.getElementById('prevMonth').onclick=()=>{current.setMonth(current.getMonth()-1);render();}
        document.getElementById('nextMonth').onclick=()=>{current.setMonth(current.getMonth()+1);render();}
        document.getElementById('todayBtn').onclick=()=>{current=new Date();render();}
        monthSelect.onchange=()=>{current.setMonth(parseInt(monthSelect.value));render();}
        yearSelect.onchange=()=>{current.setFullYear(parseInt(yearSelect.value));render();}
        render();
    });
    </script>
</body>
</html>
