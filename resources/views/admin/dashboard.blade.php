<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="admin-container">

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert-message alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-message alert-error">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    {{-- HEADER --}}
    <div class="admin-header">
        <div class="header-left">
            <h1><i class="fas fa-chart-bar"></i> Dashboard Admin</h1>
            <p class="subtitle">Selamat datang, Admin!</p>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </form>
    </div>

    {{-- SUMMARY --}}
    <div class="summary-section">
        <h2 class="section-title"><i class="fas fa-chart-pie"></i> Statistik Aspirasi</h2>
        <div class="summary-cards">
            <div class="summary-card total">
                <span class="count">{{ $total }}</span>
                <span class="label">Total</span>
            </div>
            <div class="summary-card menunggu">
                <span class="count">{{ $menunggu }}</span>
                <span class="label">Menunggu</span>
            </div>
            <div class="summary-card diproses">
                <span class="count">{{ $diproses }}</span>
                <span class="label">Diproses</span>
            </div>
            <div class="summary-card selesai">
                <span class="count">{{ $selesai }}</span>
                <span class="label">Selesai</span>
            </div>
        </div>
    </div>

    {{-- ASPIRASI TERBARU --}}
    <div class="aspirasi-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fas fa-list-alt"></i> Aspirasi Terbaru
                <span class="badge-count">{{ $aspirasis->count() }}</span>
            </h2>
            <a href="/admin/aspirasi" class="action-btn view-all">
                <i class="fas fa-edit"></i> Kelola Semua
            </a>
        </div>

        @if($aspirasis->count())
        <div class="table-container">
            <table class="aspirasi-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($aspirasis as $a)
                    <tr>
                        <td>#{{ $a->id }}</td>
                        <td>{{ $a->user->name ?? 'Anonim' }}</td>
                        <td>{{ Str::limit($a->judul ?? $a->isi, 40) }}</td>
                        <td>{{ $a->kategori->ket_kategori ?? '-' }}</td>
                        <td>{{ $a->created_at->format('d/m/Y') }}</td>
                        <td>
                            <span class="status-badge status-{{ $a->status }}">
                                {{ ucfirst($a->status) }}
                            </span>
                        </td>
                        <td>
                            {{-- INI INTINYA --}}
                            <a href="/admin/aspirasi/{{ $a->id }}/edit" class="btn-edit">
                                <i class="fas fa-edit"></i> Update
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <p>Belum ada aspirasi</p>
        </div>
        @endif
    </div>

</div>

<script>
setTimeout(() => {
    document.querySelectorAll('.alert-message').forEach(el => el.remove());
}, 3000);
</script>
</body>
</html>
