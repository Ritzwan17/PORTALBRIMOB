@extends('layouts.dashboard')
@section('title', 'Kelola Pengguna')
@section('page-title', 'Kelola Pengguna')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div><span class="text-muted">Total: {{ $users->total() }} pengguna</span></div>
    <a href="{{ route('admin.users.create') }}" class="btn-primary-portal"><i class="fas fa-plus me-2"></i>Tambah User</a>
</div>

<div class="table-portal">
    <table class="table table-hover mb-0">
        <thead>
            <tr><th>#</th><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($users as $u)
            <tr>
                <td>{{ $loop->iteration + ($users->currentPage()-1) * $users->perPage() }}</td>
                <td><div class="fw-semibold">{{ $u->name }}</div><small class="text-muted">{{ $u->phone }}</small></td>
                <td>{{ $u->email }}</td>
                <td><span class="badge bg-primary">{{ ucfirst($u->role) }}</span></td>
                <td><span class="badge-status {{ $u->is_active ? 'badge-hadir' : 'badge-alpa' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td>
                    <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                    @if($u->id !== auth()->id())
                    <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
