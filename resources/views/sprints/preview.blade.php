@extends('layouts.dashboard')

@section('content')
<div class="container my-4">
    <h3 class="mb-4 text-primary"><i class="bi bi-rocket-takeoff me-2"></i>Preview Sprint</h3>

    <p class="text-muted">Berikut daftar inisiatif yang akan dimasukkan ke Sprint baru berdasarkan task yang kamu pilih:</p>

    @foreach($tasks as $task)
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-light fw-bold">
                {{ $task->judul }}
            </div>
            <ul class="list-group list-group-flush">
                @forelse($task->inisiatifs as $inisiatif)
                    <li class="list-group-item">
                        <i class="bi bi-check-circle text-success me-2"></i>{{ $inisiatif->judul }}
                    </li>
                @empty
                    <li class="list-group-item text-muted fst-italic">Tidak ada inisiatif.</li>
                @endforelse
            </ul>
        </div>
    @endforeach

    <div class="d-flex justify-content-between">
        <a href="{{ route('task.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>

        <form action="{{ route('sprints.store') }}" method="POST">
            @csrf
            @foreach($tasks as $t)
                <input type="hidden" name="tasks[]" value="{{ $t->id }}">
            @endforeach
            <button type="submit" class="btn btn-success">
                <i class="bi bi-play-circle me-1"></i> Mulai Sprint
            </button>
        </form>
    </div>
</div>
@endsection
