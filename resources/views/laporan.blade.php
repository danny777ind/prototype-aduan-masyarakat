<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pengaduan - DUMAS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/laporan.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="laporan-page">
    <header class="laporan-header">
        <div class="container">

            <nav>
                <div class="nav-left-group">
                    <a href="{{ url('/') }}" class="nav-btn active" title="Home">
                        <i class="fas fa-home" style="font-size: 24px;"></i>
                    </a>

                    @auth
                        <a href="{{ url('/dashboard') }}" class="nav-btn outline">Dashboard</a>
                    @endauth
                </div>
            </nav>

            <h1>DUMAS</h1>

        </div>
    </header>

    <section class="laporan-hero">
        <div class="container">
            <h2>Sampaikan Pengaduan Anda</h2>
            <p>Layanan pengaduan online untuk menampung aspirasi dan keluhan masyarakat dengan proses yang mudah dan
                transparan.</p>
            <a href="#form-pengaduan" class="cta-button">Buat Pengaduan Baru</a>
        </div>
    </section>

    <section id="form-pengaduan" class="form-section">
        <div class="container">
            <h2>Formulir Pengaduan</h2>

            @if ($errors->any())
                <div
                    style="background-color: #fee2e2; color: #991b1b; padding: 15px; margin-bottom: 20px; border-radius: 8px;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="laporan-form" method="POST" action="{{ url('/laporan') }}" enctype="multipart/form-data">
                @csrf
                <div class="input-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama_lengkap" placeholder="Masukkan nama lengkap"
                        value="{{ Auth::user()->name ?? '' }}" required>
                </div>

                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Masukkan alamat email"
                        value="{{ Auth::user()->email ?? '' }}" required>
                </div>

                <div class="input-group">
                    <label for="telepon">Nomor Telepon</label>
                    <input type="tel" id="telepon" name="telepon" placeholder="Masukkan nomor telepon" required>
                </div>

                <div class="input-group">
                    <label for="kategori">Kategori Pengaduan</label>
                    <select id="kategori" name="kategori" required>
                        <option value="" disabled selected>Pilih kategori pengaduan</option>
                        <option value="infrastruktur">Infrastruktur Publik</option>
                        <option value="pelayanan">Pelayanan Publik</option>
                        <option value="lingkungan">Lingkungan Hidup</option>
                        <option value="kesehatan">Pelayanan Kesehatan</option>
                        <option value="pendidikan">Pendidikan</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="input-group">
                    <label for="judul">Judul Pengaduan</label>
                    <input type="text" id="judul" name="judul" placeholder="Masukkan judul pengaduan" required>
                </div>

                <div class="input-group">
                    <label for="deskripsi">Deskripsi Pengaduan</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5"
                        placeholder="Jelaskan detail pengaduan Anda secara lengkap dan jelas" required></textarea>
                </div>

                <div class="input-group">
                    <label for="lokasi">Lokasi Kejadian</label>
                    <input type="text" id="lokasi" name="lokasi" placeholder="Masukkan lokasi kejadian" required>
                </div>

                <div class="input-group">
                    <label>Unggah Bukti (Opsional)</label>
                    <div class="file-upload-area">
                        <label for="file-upload" style="cursor: pointer;">
                            <span>Unggah file</span>
                            <input id="file-upload" name="bukti" type="file" style="display: none;">
                        </label>
                    </div>
                </div>

                <div class="checkbox-group">
                    <input id="setuju" name="setuju" type="checkbox" required>
                    <label for="setuju">
                        Saya menyetujui bahwa data yang saya berikan adalah benar.
                    </label>
                </div>

                <div class="text-center" style="display: flex; gap: 10px">
                    <button type="submit" name="action" value="draft" class="submit-button"
                        style="background-color: #ffffff; color: black; border: 1px solid black">
                        Simpan Sebagai Draft
                    </button>

                    <button type="submit" name="action" value="kirim" class="submit-button">
                        Kirim Pengaduan
                    </button>
                </div>
            </form>
        </div>
    </section>

    <footer class="laporan-footer">
        <div class="container">
            <div class="copyright">
                <p>&copy; DUMAS</p>
            </div>
        </div>
    </footer>

</body>

</html>
