<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Portal SMKN 2 Jakarta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="{{ asset('css/portal.css') }}" rel="stylesheet">
</head>
<body>
<section class="login-section">
    <div class="login-card animate-in">
        <div class="login-logo">S2</div>
        <h2>Selamat Datang!</h2>
        <p class="login-subtitle">Portal SMKN 2 Jakarta</p>

        @if(session('error'))
            <div class="alert alert-danger alert-portal"><i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fas fa-envelope text-muted"></i></span>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="nama@smkn2jkt.sch.id" required autofocus>
                </div>
                @error('email') <div class="text-danger mt-1" style="font-size:0.85rem;">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                </div>
                @error('password') <div class="text-danger mt-1" style="font-size:0.85rem;">{{ $message }}</div> @enderror
            </div>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label" for="remember" style="font-size:0.9rem;">Ingat Saya</label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary-portal w-100 py-2"><i class="fas fa-sign-in-alt me-2"></i>Masuk</button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="text-muted text-decoration-none" style="font-size:0.9rem;">
                <i class="fas fa-arrow-left me-1"></i>Kembali ke Beranda
            </a>
        </div>
    </div>
</section>
</body>
</html>
