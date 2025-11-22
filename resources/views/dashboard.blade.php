<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - DUMAS</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <nav class="navbar">
        <div class="nav-left-group">
            <a href="{{ url('/') }}" class="nav-btn" title="Home">
                <i class="fas fa-home" style="font-size: 24px;"></i>
            </a>
            <a href="#" class="nav-btn active">Dashboard</a>
        </div>
        <div class="navbar-right">
            <div class="navbar-profile-card">
                <div class="profile-info">
                    <span class="profile-name">{{ Auth::user()->name }}</span>
                    <span class="profile-role">Warga Desa Suka Maju</span>
                </div>
                <form action="{{ url('/logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn-logout-simple" title="Keluar"><i
                            class="fas fa-sign-out-alt"></i></button>
                </form>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h1>DUMAS</h1>
            <p>ADUAN MASYARAKAT</p>
        </div>
    </section>

    <section class="dashboard-section">
        <div class="dashboard-container">
            <div class="dashboard-card">

                <div class="dashboard-header">
                    <div class="status-nav">
                        <div class="status-item active" onclick="switchTab('draft', this)">
                            <div class="status-icon"><i class="fas fa-file-alt"></i></div>
                            <span class="status-label">Draft</span>
                        </div>
                        <div class="status-item" onclick="switchTab('pengajuan', this)">
                            <div class="status-icon"><i class="fas fa-paper-plane"></i></div>
                            <span class="status-label">Pengajuan</span>
                        </div>
                        <div class="status-item" onclick="switchTab('proses', this)">
                            <div class="status-icon"><i class="fas fa-sync-alt"></i></div>
                            <span class="status-label">Proses</span>
                        </div>
                        <div class="status-item" onclick="switchTab('riwayat', this)">
                            <div class="status-icon"><i class="fas fa-history"></i></div>
                            <span class="status-label">Riwayat</span>
                        </div>
                    </div>

                    <a href="{{ url('/laporan') }}" class="btn-create-new">
                        <i class="fas fa-plus"></i> Buat Laporan Baru
                    </a>
                </div>

                <div class="dashboard-content-area">
                    <div id="draft" class="content-tab active">
                        @if ($drafts->isEmpty())
                            <p class="empty-state">Belum ada laporan di Draft</p>
                        @else
                            @foreach ($drafts as $item)
                                <div class="list-item">

                                    <div class="item-details">
                                        <span class="item-title">{{ $item->judul }}</span>
                                        <span class="item-category">
                                            <i class="fas fa-tag"></i> {{ $item->kategori }}
                                        </span>
                                    </div>

                                    <div class="item-actions">

                                        <form action="{{ url('/laporan/' . $item->id . '/ajukan') }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn-action btn-submit">Ajukan</button>
                                        </form>

                                        <form action="{{ url('/laporan/' . $item->id . '/hapus') }}" method="POST"
                                            style="display:inline;"
                                            onsubmit="return confirm('Yakin ingin menghapus?');">
                                            @csrf
                                            <button type="submit" class="btn-action btn-delete">Hapus</button>
                                        </form>

                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <div id="pengajuan" class="content-tab">
                        @if ($pengajuans->isEmpty())
                            <p class="empty-state">Belum ada pengajuan</p>
                        @else
                            @foreach ($pengajuans as $item)
                                <div class="list-item">
                                    <span class="item-title">{{ $item->judul }}</span>
                                    <span class="item-status">{{ $item->status }}</span>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <div id="proses" class="content-tab">
                        @if ($proses->isEmpty())
                            <p class="empty-state">Belum ada Diproses</p>
                        @else
                            @foreach ($proses as $item)
                                <div class="list-item">
                                    <span class="item-title">{{ $item->judul }}</span>
                                    <span class="item-status">{{ $item->status }}</span>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <div id="riwayat" class="content-tab">
                        @if ($riwayats->isEmpty())
                            <p class="empty-state">Belum ada riwayat</p>
                        @else
                            @foreach ($riwayats as $item)
                                <div class="list-item">
                                    <span class="item-title">{{ $item->judul }}</span>
                                    <span class="item-status">{{ $item->status }}</span>
                                </div>
                            @endforeach
                        @endif
                    </div>

                </div>

            </div>
        </div>
    </section>

    <div class="fab-container" id="fab-container">
        <div class="fab-toggle" id="fab-toggle"><i class="fas fa-th-large"></i></div>
        <a href="{{ url('/laporan') }}" class="fab-button"><i class="fas fa-pen-to-square"></i></a>
    </div>

    <script src="{{ asset('JavaScript/script.js') }}"></script>

</body>

</html>
