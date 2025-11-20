<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk - DUMAS</title>
  <link rel="stylesheet" href="{{ asset('css/daftar.css') }}"> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
  <div class="auth-container">
    
    <div class="auth-form-side">
        <form action="{{ url('/auth/login') }}" method="POST">
            @csrf <h1>Selamat Datang Kembali! 👋</h1>
            <p class="auth-subtitle">Silakan masuk ke akun Anda.</p>
            
            @if ($errors->any())
                <div style="background-color: #fee2e2; color: #991b1b; padding: 10px; border-radius: 10px; margin-bottom: 15px; font-size: 14px;">
                    <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                </div>
            @endif

            <div class="input-group">
                <label for="email">Alamat Email</label>
                <input type="email" id="email" name="email" placeholder="nama@email.com" required>
            </div>

            <div class="input-group">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
            </div>
            
            <button type="submit" class="btn-submit">
                Masuk Sekarang <i class="fas fa-arrow-right"></i>
            </button>
            
            <p class="bottom-link">
                Belum punya akun? <a href="{{ url('/daftar') }}">Daftar Akun</a>
            </p>
        </form>
    </div>

    <div class="auth-visual-side">
        <div class="visual-icon">
            <i class="fas fa-shield-alt"></i>
        </div>
        <h2>Akses Aman</h2>
        <p>
            Kami menjaga privasi dan keamanan data laporan Anda dengan standar enkripsi terkini.
        </p>
    </div>

  </div>
</body>
</html>