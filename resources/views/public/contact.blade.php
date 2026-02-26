@extends('layouts.public')
@section('title', 'Kontak Kami - SMKN 2 Jakarta')
@section('content')
<section style="padding-top:100px;" class="section">
    <div class="container">
        <div class="section-title">
            <h2>Hubungi Kami</h2>
            <p>Kirimkan pesan atau kunjungi kami</p>
            <div class="title-underline"></div>
        </div>

        @if(session('success'))
        <div class="alert alert-success alert-portal mb-4"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
        @endif

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="widget-card p-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-paper-plane me-2 text-primary"></i>Kirim Pesan</h5>
                    <form method="POST" action="{{ route('contact.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Subjek</label>
                                <input type="text" name="subject" class="form-control" value="{{ old('subject') }}" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Pesan</label>
                                <textarea name="message" class="form-control" rows="5" required>{{ old('message') }}</textarea>
                                @error('message') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-primary-portal"><i class="fas fa-send me-2"></i>Kirim Pesan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="widget-card p-4 mb-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Informasi Kontak</h5>
                    <div class="mb-3"><div class="fw-semibold"><i class="fas fa-map-marker-alt me-2 text-danger"></i>Alamat</div><p class="text-muted mb-0 ms-4">Jl. Batu Ampar III No.3, Condet, Kramat Jati, Jakarta Timur, DKI Jakarta 13510</p></div>
                    <div class="mb-3"><div class="fw-semibold"><i class="fas fa-phone me-2 text-success"></i>Telepon</div><p class="text-muted mb-0 ms-4">(021) 8093052</p></div>
                    <div class="mb-3"><div class="fw-semibold"><i class="fas fa-envelope me-2 text-primary"></i>Email</div><p class="text-muted mb-0 ms-4">info@smkn2jkt.sch.id</p></div>
                    <div class="mb-0"><div class="fw-semibold"><i class="fas fa-clock me-2 text-warning"></i>Jam Operasional</div><p class="text-muted mb-0 ms-4">Senin - Jumat: 07.00 - 15.00 WIB</p></div>
                </div>
                <div class="widget-card p-0 overflow-hidden" style="border-radius:var(--radius);">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.8!2d106.87!3d-6.28!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTYnNDguMCJTIDEwNsKwNTInMTIuMCJF!5e0!3m2!1sid!2sid!4v1" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
