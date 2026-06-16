<div class="card border rounded-3 shadow-sm mb-3">
    <div class="card-header d-flex justify-content-between align-items-center bg-light py-2">
        <div>
            <i class="bi bi-journal-text me-2 text-primary"></i> {{ $m->judul }}
        </div>
        <button class="btn btn-sm toggle-btn" data-target="#materi{{ $m->id }}">
            <i class="bi bi-chevron-down"></i>
        </button>
    </div>
    <div id="materi{{ $m->id }}" class="toggle-content d-none bg-light p-2">
        <div class="row g-2">
            @foreach ($m->tasks->chunk(ceil($m->tasks->count() / 2)) as $chunk)
                <div class="col-12 col-md-6">
                    @foreach ($chunk as $index => $t)
                        <label class="list-group-item list-group-item-action task-item d-flex justify-content-between align-items-center border rounded-2 mb-1 p-2 small">
                            <div class="me-2">
                                <span class="fw-bold">
                                    {{ $loop->parent->index * ceil($m->tasks->count() / 2) + $loop->index + 1 }}.
                                </span>
                                <span class="task-title"><strong>{{ $t->judul }}</strong></span>
                                <span class="text-muted small">( {{ $m->judul }})</span>
                                @if($t->sudah_dipilih)
                                    <span class="badge bg-success ms-1">✔</span>
                                @endif
                            </div>
                            <input type="checkbox"
                                   class="form-check-input task-check"
                                   value="{{ $t->id }}"
                                   data-title="{{ strtolower($t->judul) }} {{ strtolower($m->judul) }}"
                                   @if($t->sudah_dipilih) checked @endif>
                        </label>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</div>
