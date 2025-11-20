<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DUMAS - Aduan Masyarakat</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>
  
  <nav class="navbar">
    <div class="nav-left-group">
        
        <a href="{{ url('/') }}" class="nav-btn active" title="Home">
            <i class="fas fa-home" style="font-size: 18px;"></i>
        </a>

      @auth
        <a href="{{ url('/dashboard') }}" class="nav-btn outline">Dashboard</a>
      @endauth

    </div>

    <div class="navbar-right">
        @guest
            <a href="{{ url('/daftar') }}" class="btn daftar">Daftar</a>
            <a href="{{ url('/login') }}" class="btn masuk">Masuk</a>
        @endguest

        @auth
            <div class="navbar-profile-card">
                
                <div class="profile-info">
                    <span class="profile-name">{{ Auth::user()->name }}</span>
                    <span class="profile-role">Warga Desa Suka Maju</span>
                </div>
                
                <form action="{{ url('/logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout-simple" title="Keluar">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>

            </div>
        @endauth
    </div>
  </nav>

  <section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <h1>DUMAS</h1>
      <p>ADUAN MASYARAKAT</p>
    </div>
  </section>

  <section class="testimonial-section">
    <div class="testimonial-container">
      <div class="testimonial-card">
        <div class="img-area">
          <img src="{{ asset('Ir. Hizkia H.W.png') }}" alt="Kepala Desa">
          <h3>Ir. Hizkia H.W</h3>
          <p>Kepala Desa</p>
        </div>
        <div class="content-area">
          <p>
            “Keamanan dan kenyamanan warga merupakan sebuah prioritas bagi kami, 
            oleh karena itu untuk mempermudah setiap keluhan dari masyarakat kami 
            mengintegrasikan sistem desa dengan platform DUMAS agar mempermudah 
            komunikasi antara pemerintah dengan masyarakat sehingga proses Birokrasi 
            tidak lagi membutuhkan atau memakan waktu yang lama, sehingga tercipta 
            lingkungan yang nyaman dan juga kondusif.”
          </p>
        </div>
      </div>
    </div>
  </section>

  <div class="fab-container" id="fab-container">
    <div class="fab-toggle" id="fab-toggle">
      <i class="fas fa-th-large"></i>
    </div>
    <a href="{{ url('/laporan') }}" class="fab-button" title="Buat Laporan Baru">
      <i class="fas fa-pen-to-square"></i>
    </a>
  </div>

  <script src="{{ asset('JavaScript/script.js') }}"></script>

</body>
</html>