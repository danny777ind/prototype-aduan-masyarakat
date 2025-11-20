<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun - DUMAS</title>
  <link rel="stylesheet" href="{{ asset('css/daftar.css') }}"> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
  <div class="auth-container">
    
    <div class="auth-visual-side">
        <div class="visual-icon">
            <i class="fas fa-rocket"></i>
        </div>
        <h2>Mulai Perubahan</h2>
        <p>
            Satu laporan, bisa membawa dampak besar.
        </p>
    </div>

    <div class="auth-form-side">
        <form method="POST" action="{{ url('/daftar') }}">
            @csrf
            
            <h1>Buat Akun Baru</h1>
            <p class="auth-subtitle">Isi data diri Anda dengan benar.</p>

            @if(session('success'))
                <div style="background-color: #dcfce7; color: #166534; padding: 15px; border-radius: 15px; margin-bottom: 20px; font-size: 14px;">
                {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div style="background-color: #fee2e2; color: #991b1b; padding: 15px; border-radius: 15px; margin-bottom: 20px; font-size: 14px;">
                    <ul style="margin: 0; padding-left: 15px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="input-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="name" placeholder="Cth: Budi Santoso" required>
            </div>

            <div class="input-group">
                <label for="email">Alamat Email</label>
                <input type="email" id="email" name="email" placeholder="nama@email.com" required>
            </div>

            <div class="input-group">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" placeholder="Min. 8 karakter" required>
            </div>

            <div class="input-group">
                <label for="password_confirmation">Konfirmasi Sandi</label>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" required>
            </div>

            <button type="submit" class="btn-submit">
                Daftar Sekarang
            </button>

            <p class="bottom-link">
                Sudah punya akun? <a href="{{ url('/login') }}">Masuk</a>
            </p>
        </form>
    </div>

  </div>
</body>
</html>