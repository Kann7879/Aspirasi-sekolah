<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Sistem Aspirasi</title>
    <link rel="stylesheet" href="{{ asset('css/siswa/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Alert -->
        @if(session('success'))
        <div class="alert">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
        @endif

        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-user-graduate"></i> Dashboard Siswa</h1>
            <p>Selamat datang, <strong>{{ auth()->user()->name ?? 'Siswa' }}</strong>. Pilih menu di bawah untuk melanjutkan.</p>
        </div>

        <!-- Menu Options -->
        <div class="menu-options">
            <a href="/siswa/aspirasi/create" class="menu-item">
                <div class="menu-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <div class="menu-content">
                    <h3>Kirim Aspirasi Baru</h3>
                    <p>Unggah aspirasi, saran, atau masukan untuk sekolah</p>
                </div>
            </a>

            <a href="/siswa/aspirasi" class="menu-item">
                <div class="menu-icon">
                    <i class="fas fa-list-alt"></i>
                </div>
                <div class="menu-content">
                    <h3>Lihat Aspirasi Saya</h3>
                    <p>Lihat semua aspirasi yang telah Anda kirim dan pantau statusnya</p>
                </div>
            </a>
        </div>

        <!-- Logout -->
        <div class="logout-section">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <script>
        // Auto-hide alert after 5 seconds
        @if(session('success'))
        setTimeout(() => {
            const alert = document.querySelector('.alert');
            if (alert) {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.3s';
                setTimeout(() => alert.remove(), 300);
            }
        }, 5000);
        @endif
    </script>
</body>
</html>