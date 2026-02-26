@extends('layouts.public')
@section('title', $article->title . ' - SMKN 2 Jakarta')
@section('content')
<section style="padding-top:100px;" class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('articles') }}">Berita</a></li><li class="breadcrumb-item active">Detail</li></ol>
                </nav>
                <div class="widget-card p-4">
                    <span class="badge-category badge-{{ $article->category }} mb-3 d-inline-block">{{ ucfirst($article->category) }}</span>
                    <h1 class="fw-bold mb-3" style="font-size:1.8rem;">{{ $article->title }}</h1>
                    <div class="d-flex gap-3 text-muted mb-4" style="font-size:0.9rem;">
                        <span><i class="far fa-user me-1"></i>{{ $article->author->name ?? 'Admin' }}</span>
                        <span><i class="far fa-calendar me-1"></i>{{ $article->published_at?->format('d M Y') }}</span>
                        <span><i class="far fa-eye me-1"></i>{{ $article->views ?? 0 }} views</span>
                    </div>
                    <hr>
                    <div class="article-content" style="line-height:1.9;font-size:1rem;">{!! nl2br(e($article->content)) !!}</div>
                </div>
                <div class="text-center mt-4"><a href="{{ route('articles') }}" class="btn-outline-portal"><i class="fas fa-arrow-left me-2"></i>Kembali ke Berita</a></div>
            </div>
        </div>
    </div>
</section>
@endsection
