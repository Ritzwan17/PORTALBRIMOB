@extends('layouts.dashboard')
@section('title', isset($article) ? 'Edit Artikel' : 'Tulis Artikel')
@section('page-title', isset($article) ? 'Edit Artikel' : 'Tulis Artikel')
@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="widget-card p-4">
            <form method="POST" action="{{ isset($article) ? route('admin.articles.update', $article) : route('admin.articles.store') }}" enctype="multipart/form-data">
                @csrf
                @if(isset($article)) @method('PUT') @endif
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Judul Artikel</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $article->title ?? '') }}" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-select">
                            @foreach(['berita','pengumuman','agenda'] as $c)
                            <option value="{{ $c }}" {{ old('category', $article->category ?? '') === $c ? 'selected' : '' }}>{{ ucfirst($c) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" {{ old('status', $article->status ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $article->status ?? '') === 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Gambar</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Excerpt (Ringkasan)</label>
                        <textarea name="excerpt" class="form-control" rows="2">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Konten</label>
                        <textarea name="content" class="form-control" rows="12" required>{{ old('content', $article->content ?? '') }}</textarea>
                    </div>
                    <div class="col-12">
                        <hr>
                        <button type="submit" class="btn-primary-portal"><i class="fas fa-save me-2"></i>{{ isset($article) ? 'Update' : 'Publish' }}</button>
                        <a href="{{ route('admin.articles') }}" class="btn btn-light ms-2">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
