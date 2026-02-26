@extends('layouts.public')
@section('title', 'Galeri - SMKN 2 Jakarta')
@section('content')
<section style="padding-top:100px;" class="section">
    <div class="container">
        <div class="section-title">
            <h2>Galeri Foto & Video</h2>
            <p>Dokumentasi kegiatan SMKN 2 Jakarta</p>
            <div class="title-underline"></div>
        </div>
        <div class="row g-4">
            @forelse($galleries as $item)
            <div class="col-md-4 col-6">
                <div class="card-portal">
                    <div class="card-img-top d-flex align-items-center justify-content-center" style="height:220px;">
                        @if($item->type === 'video')
                            <i class="fas fa-play-circle fa-4x text-white" style="opacity:0.7;"></i>
                        @else
                            @if($item->file_path)
                                <img src="{{ asset('storage/'.$item->file_path) }}" alt="{{ $item->title }}" class="w-100 h-100" style="object-fit:cover;">
                            @else
                                <i class="fas fa-image fa-3x text-white" style="opacity:0.5;"></i>
                            @endif
                        @endif
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $item->title }}</h6>
                        <small class="text-muted">{{ $item->created_at->format('d M Y') }}</small>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5"><i class="fas fa-images fs-1 text-muted mb-3"></i><p class="text-muted">Belum ada galeri.</p></div>
            @endforelse
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $galleries->links() }}</div>
    </div>
</section>
@endsection
