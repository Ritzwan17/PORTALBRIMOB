@extends('layouts.public')
@section('title', 'PPDB - SMKN 2 Jakarta')
@section('content')
<section style="padding-top:100px;" class="section">
    <div class="container">
        <div class="section-title">
            <h2>Penerimaan Peserta Didik Baru (PPDB)</h2>
            <p>Informasi pendaftaran siswa baru tahun ajaran {{ date('Y') }}/{{ date('Y')+1 }}</p>
            <div class="title-underline"></div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="widget-card p-4 mb-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Alur Pendaftaran</h5>
                    <div class="row g-3">
                        @php $steps = ['Registrasi Online','Upload Berkas','Seleksi & Tes','Pengumuman','Daftar Ulang']; @endphp
                        @foreach($steps as $i => $step)
                        <div class="col text-center">
                            <div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center fw-bold text-white" style="width:48px;height:48px;background:var(--gradient-primary);">{{ $i+1 }}</div>
                            <small class="fw-semibold">{{ $step }}</small>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="widget-card p-4 mb-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-file-alt me-2 text-warning"></i>Persyaratan</h5>
                    <ul>
                        <li class="mb-2">Lulusan SMP/MTs sederajat</li>
                        <li class="mb-2">Ijazah / Surat Keterangan Lulus</li>
                        <li class="mb-2">SKHUN / Nilai Rapor Semester 1-5</li>
                        <li class="mb-2">Akta Kelahiran</li>
                        <li class="mb-2">Kartu Keluarga</li>
                        <li class="mb-2">Pas Foto 3x4 (4 lembar)</li>
                        <li class="mb-2">Surat Keterangan Sehat</li>
                    </ul>
                </div>
                <div class="widget-card p-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-graduation-cap me-2 text-success"></i>Program Keahlian Tersedia</h5>
                    <div class="row g-3">
                        @foreach($departments as $dept)
                        <div class="col-md-6">
                            <div class="p-3 rounded" style="background:var(--gray-100);">
                                <div class="fw-bold">{{ $dept->name }}</div>
                                <small class="text-muted">{{ $dept->code }}</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="widget-card p-4 mb-4" style="background:var(--gradient-primary);color:white;">
                    <h5 class="fw-bold mb-3"><i class="fas fa-calendar me-2"></i>Jadwal PPDB</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3"><div class="fw-bold">Pendaftaran Online</div><small>1 Maret - 30 April {{ date('Y') }}</small></li>
                        <li class="mb-3"><div class="fw-bold">Seleksi & Tes</div><small>1 - 15 Mei {{ date('Y') }}</small></li>
                        <li class="mb-3"><div class="fw-bold">Pengumuman</div><small>1 Juni {{ date('Y') }}</small></li>
                        <li class="mb-0"><div class="fw-bold">Daftar Ulang</div><small>5 - 15 Juni {{ date('Y') }}</small></li>
                    </ul>
                </div>
                <div class="widget-card p-4">
                    <h5 class="fw-bold mb-3"><i class="fas fa-phone me-2 text-primary"></i>Info Lebih Lanjut</h5>
                    <p class="mb-2"><i class="fas fa-phone me-2 text-muted"></i>(021) 8093052</p>
                    <p class="mb-2"><i class="fas fa-envelope me-2 text-muted"></i>ppdb@smkn2jkt.sch.id</p>
                    <p class="mb-0"><i class="fab fa-whatsapp me-2 text-success"></i>0812-3456-7890</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
