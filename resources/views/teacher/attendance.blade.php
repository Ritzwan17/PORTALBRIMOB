@extends('layouts.dashboard')
@section('title', 'Input Absensi')
@section('page-title', 'Input Absensi - ' . $classroom->name)
@section('content')
<div class="widget-card p-4">
    <form method="POST" action="{{ route('teacher.attendance.store', $classroom) }}">
        @csrf
        <div class="row g-3 mb-3">
            <div class="col-md-3"><label class="form-label">Tanggal</label><input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
            <div class="col-md-3"><label class="form-label">Mata Pelajaran</label><select name="subject_id" class="form-select">@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
        </div>
        <div class="table-portal">
            <table class="table mb-0">
                <thead><tr><th>#</th><th>Nama Siswa</th><th>Status</th><th>Keterangan</th></tr></thead>
                <tbody>
                    @foreach($students as $i => $st)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td class="fw-semibold">{{ $st->name }}</td>
                        <td>
                            <input type="hidden" name="students[{{ $st->id }}][user_id]" value="{{ $st->id }}">
                            <div class="d-flex gap-2">
                                @foreach(['hadir','izin','sakit','alpa'] as $status)
                                <div class="form-check">
                                    <input type="radio" name="students[{{ $st->id }}][status]" value="{{ $status }}" class="form-check-input" id="st{{ $st->id }}{{ $status }}" {{ $status === 'hadir' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="st{{ $st->id }}{{ $status }}" style="font-size:0.85rem;">{{ ucfirst($status) }}</label>
                                </div>
                                @endforeach
                            </div>
                        </td>
                        <td><input type="text" name="students[{{ $st->id }}][notes]" class="form-control form-control-sm" placeholder="Opsional"></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3"><button type="submit" class="btn-primary-portal"><i class="fas fa-save me-2"></i>Simpan Absensi</button></div>
    </form>
</div>
@endsection
