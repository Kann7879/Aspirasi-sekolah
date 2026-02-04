<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Aspirasi - Admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin/aspirasi.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="aspirasi-container">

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

    <div class="aspirasi-header">
        <div class="header-left">
            <h1><i class="fas fa-edit"></i> Kelola Aspirasi</h1>
            <p class="subtitle">Total: {{ $aspirasi->count() }} aspirasi</p>
        </div>
        <a href="/admin/dashboard" class="back-btn">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    @if($aspirasi->count() > 0)
    <div class="aspirasi-grid">
        @foreach($aspirasi as $a)
        <div class="aspirasi-card" data-status="{{ $a->status }}">
            <div class="card-header">
                <div class="card-meta">
                    <span class="card-id">#{{ $a->id }}</span>
                    <span class="card-date">
                        <i class="far fa-calendar"></i>
                        {{ $a->created_at->format('d M Y') }}
                    </span>
                </div>
                <h3 class="card-title">{{ $a->judul }}</h3>
                <div class="current-status">
                    <span class="status-badge status-{{ $a->status }}">
                        {{ ucfirst($a->status) }}
                    </span>
                </div>
                <p class="card-content">{{ $a->isi }}</p>
                
                <div class="card-info">
                    <span class="author">
                        <i class="fas fa-user-circle"></i>
                        {{ $a->user->name ?? 'Anonim' }}
                    </span>
                    <span class="current-category">
                        <i class="fas fa-tag"></i>
                        {{ $a->kategori->ket_kategori ?? 'Tanpa Kategori' }}
                    </span>
                </div>
            </div>

            <form method="POST" action="/admin/aspirasi/{{ $a->id }}" class="update-form">
                @csrf
                @method('PUT')
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="kategori_{{ $a->id }}">
                            <i class="fas fa-tags"></i> Kategori
                        </label>
                        <select name="kategori_id" id="kategori_{{ $a->id }}" class="form-control" required>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id }}"
                                    {{ $a->kategori_id == $k->id ? 'selected' : '' }}>
                                    {{ $k->ket_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="status_{{ $a->id }}">
                            <i class="fas fa-chart-line"></i> Status
                        </label>
                        <select name="status" id="status_{{ $a->id }}" class="form-control" required>
                            <option value="menunggu" {{ $a->status == 'menunggu' ? 'selected' : '' }}>
                                Menunggu
                            </option>
                            <option value="diproses" {{ $a->status == 'diproses' ? 'selected' : '' }}>
                                Diproses
                            </option>
                            <option value="selesai" {{ $a->status == 'selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>
                        </select>
                    </div>
                    
                    <div class="form-group full-width">
                        <label for="feedback_{{ $a->id }}">
                            <i class="fas fa-comment-dots"></i> Feedback untuk Siswa
                        </label>
                        <textarea name="feedback" id="feedback_{{ $a->id }}" 
                                  class="form-control" rows="4" 
                                  placeholder="Berikan feedback untuk siswa..." 
                                  maxlength="500">{{ $a->feedback }}</textarea>
                        <div class="form-bottom">
                            <span class="hint-text">Feedback akan dikirimkan ke email siswa</span>
                            <span class="char-count">0/500 karakter</span>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
        @endforeach
    </div>
    @else
    <div class="empty-state">
        <i class="fas fa-inbox"></i>
        <h3>Belum ada aspirasi</h3>
        <p>Tidak ada aspirasi yang perlu dikelola saat ini.</p>
        <a href="/admin/dashboard" class="action-btn-primary">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>
    @endif

</div>

<script>
// Auto-hide alerts
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert-message');
    alerts.forEach(alert => {
        alert.style.opacity = '0';
        alert.style.transform = 'translateY(-10px)';
        setTimeout(() => alert.remove(), 300);
    });
}, 3000);

// Character counter for feedback
document.querySelectorAll('textarea').forEach(textarea => {
    const charCount = textarea.parentElement.querySelector('.char-count');
    
    // Update initial count
    charCount.textContent = `${textarea.value.length}/500 karakter`;
    if (textarea.value.length > 500) {
        charCount.style.color = '#ef476f';
    } else {
        charCount.style.color = '#6c757d';
    }
    
    // Update on input
    textarea.addEventListener('input', function() {
        charCount.textContent = `${this.value.length}/500 karakter`;
        if (this.value.length > 500) {
            charCount.style.color = '#ef476f';
        } else {
            charCount.style.color = '#6c757d';
        }
    });
});

// Status badge color based on current status
document.querySelectorAll('.aspirasi-card').forEach(card => {
    const status = card.getAttribute('data-status');
    const statusSelect = card.querySelector('select[name="status"]');
    
    // Add event listener to change card border color when status changes
    statusSelect.addEventListener('change', function() {
        card.setAttribute('data-status', this.value);
    });
});
</script>
</body>
</html>