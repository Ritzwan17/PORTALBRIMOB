@extends('layouts.public')
@section('title', 'Berita & Informasi - SMKN 2 Jakarta')
@section('content')
<section style="padding-top:100px;" class="section">
    <div class="container">
        <div class="section-title">
            <h2>Berita & Informasi</h2>
            <p>Ikuti perkembangan terkini dari SMKN 2 Jakarta</p>
            <div class="title-underline"></div>
        </div>
        <div class="row g-4">
            @forelse($articles as $article)
            <div class="col-md-4">
                <div class="card-portal">
                    <div class="card-img-top d-flex align-items-center justify-content-center text-white"><i class="fas fa-newspaper fa-3x" style="opacity:0.5"></i></div>
                    <div class="card-body">
                        <div class="card-meta">
                            <span class="badge-category badge-{{ $article->category }}">{{ ucfirst($article->category) }}</span>
                            <span><i class="far fa-clock me-1"></i>{{ $article->published_at?->format('d M Y') }}</span>
                        </div>
                        <h5 class="card-title">{{ Str::limit($article->title, 60) }}</h5>
                        <p class="card-text">{{ Str::limit($article->excerpt ?? strip_tags($article->content), 120) }}</p>
                        <a href="{{ route('article.show', $article->slug) }}" class="btn btn-sm btn-outline-portal">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5"><i class="fas fa-newspaper fs-1 text-muted mb-3"></i><p class="text-muted">Belum ada berita tersedia.</p></div>
            @endforelse
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $articles->links() }}</div>
    </div>
</section>
@endsection
