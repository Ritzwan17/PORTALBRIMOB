@extends('layouts.dashboard')
@section('title', 'Input Nilai')
@section('page-title', 'Input Nilai - ' . $classroom->name)
@section('content')
<div class="widget-card p-4">
    <form method="POST" action="{{ route('teacher.grades.store', $classroom) }}">
        @csrf
        <div class="row g-3 mb-3">
            <div class="col-md-4"><label class="form-label">Mata Pelajaran</label><select name="subject_id" class="form-select">@foreach($subjects as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label">Semester</label><select name="semester_id" class="form-select">@foreach($semesters as $sem)<option value="{{ $sem->id }}">{{ $sem->name }}</option>@endforeach</select></div>
        </div>
        <div class="table-portal">
            <table class="table mb-0">
                <thead><tr><th>#</th><th>Nama Siswa</th><th>Tugas</th><th>UTS</th><th>UAS</th></tr></thead>
                <tbody>
                    @foreach($students as $i => $st)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td class="fw-semibold">{{ $st->name }}<input type="hidden" name="grades[{{ $st->id }}][user_id]" value="{{ $st->id }}"></td>
                        <td><input type="number" name="grades[{{ $st->id }}][assignment_grade]" class="form-control form-control-sm" min="0" max="100" style="width:80px;"></td>
                        <td><input type="number" name="grades[{{ $st->id }}][mid_exam_grade]" class="form-control form-control-sm" min="0" max="100" style="width:80px;"></td>
                        <td><input type="number" name="grades[{{ $st->id }}][final_exam_grade]" class="form-control form-control-sm" min="0" max="100" style="width:80px;"></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3"><button type="submit" class="btn-primary-portal"><i class="fas fa-save me-2"></i>Simpan Nilai</button></div>
    </form>
</div>
@endsection
