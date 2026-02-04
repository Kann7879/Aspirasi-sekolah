<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History Aspirasi - Sistem Aspirasi Sekolah</title>
    <link rel="stylesheet" href="{{ asset('css/siswa/history.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="history-header">
            <h1><i class="fas fa-history"></i> History Aspirasi</h1>
            <p>Riwayat semua aspirasi yang telah Anda kirim</p>
            
            <!-- Navigation -->
            <div class="nav-links">
                <a href="/siswa/dashboard" class="nav-link">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="/siswa/aspirasi/create" class="nav-link">
                    <i class="fas fa-plus"></i> Input Aspirasi Baru
                </a>
            </div>
        </div>

        @if($aspirasi->count() > 0)
            <!-- Daftar Aspirasi -->
            <div class="aspirasi-list">
                @foreach($aspirasi as $a)
                <div class="aspirasi-card {{ $a->status ?? 'menunggu' }}">
                    <!-- Card Header -->
                    <div class="card-header">
                        <div class="aspirasi-title">
                            {{ $a->judul ?? 'Tanpa Judul' }}
                        </div>
                        
                        <!-- Status Badge -->
                        @php
                            $status = strtolower($a->status ?? 'menunggu');
                            $statusText = ucfirst($a->status ?? 'Menunggu');
                        @endphp
                        <span class="status-badge status-{{ $status }}">
                            {{ $statusText }}
                        </span>
                    </div>

                    <!-- Meta Information -->
                    <div class="card-meta">
                        <div class="meta-item">
                            <i class="fas fa-calendar"></i>
                            {{ $a->created_at->format('d M Y') }}
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-clock"></i>
                            {{ $a->created_at->format('H:i') }}
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-tag"></i>
                            {{ $a->kategori->ket_kategori ?? $a->kategori->nama ?? 'Tanpa Kategori' }}
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="aspirasi-content">
                        {{ $a->isi ?? $a->deskripsi }}
                    </div>

                    <!-- Feedback -->
                    @if($a->feedback)
                    <div class="feedback-section">
                        <div class="feedback-title">
                            <i class="fas fa-comment-dots"></i> Feedback dari Admin
                        </div>
                        <div class="feedback-content">
                            {{ $a->feedback }}
                        </div>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-inbox"></i>
                </div>
                <h3>Belum ada aspirasi</h3>
                <p>Anda belum mengirimkan aspirasi apapun.</p>
                <a href="/siswa/aspirasi/create" class="nav-link">
                    <i class="fas fa-plus"></i> Kirim Aspirasi Pertama
                </a>
            </div>
        @endif
    </div>

    <script>
        // Smooth scroll for better UX
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>