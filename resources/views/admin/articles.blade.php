@extends('layouts.dashboard')
@section('title', 'Kelola Berita')
@section('page-title', 'Kelola Berita')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <span class="text-muted">Total: {{ $articles->total() }} artikel</span>
    <a href="{{ route('admin.articles.create') }}" class="btn-primary-portal"><i class="fas fa-plus me-2"></i>Tulis Artikel</a>
</div>
<div class="table-portal">
    <table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
        <tbody>
            @foreach($articles as $a)
            <tr>
                <td>{{ $loop->iteration + ($articles->currentPage()-1) * $articles->perPage() }}</td>
                <td><div class="fw-semibold">{{ Str::limit($a->title, 50) }}</div><small class="text-muted">{{ $a->author->name ?? '-' }}</small></td>
                <td><span class="badge-category badge-{{ $a->category }}">{{ ucfirst($a->category) }}</span></td>
                <td><span class="badge {{ $a->status === 'published' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($a->status) }}</span></td>
                <td><small>{{ $a->published_at?->format('d M Y') ?? '-' }}</small></td>
                <td>
                    <a href="{{ route('admin.articles.edit', $a) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                    <form action="{{ route('admin.articles.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $articles->links() }}</div>
@endsection
