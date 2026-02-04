<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Aspirasi</title>
    <link rel="stylesheet" href="{{ asset('css/admin/aspirasi-edit.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="aspirasi-container">

    <div class="aspirasi-header">
        <h1><i class="fas fa-edit"></i> Edit Aspirasi #{{ $aspirasi->id }}</h1>
        <a href="/admin/dashboard" class="action-btn-primary">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="aspirasi-card">
        <h3>{{ $aspirasi->judul }}</h3>
        <p>{{ $aspirasi->isi }}</p>

        <form method="POST" action="/admin/aspirasi/{{ $aspirasi->id }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label><i class="fas fa-tags"></i> Kategori</label>
                <select name="kategori_id" required>
                    @foreach($kategori as $k)
                        <option value="{{ $k->id }}"
                            {{ $aspirasi->kategori_id == $k->id ? 'selected' : '' }}>
                            {{ $k->ket_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label><i class="fas fa-chart-line"></i> Status</label>
                <select name="status" required>
                    <option value="menunggu" {{ $aspirasi->status=='menunggu'?'selected':'' }}>Menunggu</option>
                    <option value="diproses" {{ $aspirasi->status=='diproses'?'selected':'' }}>Diproses</option>
                    <option value="selesai" {{ $aspirasi->status=='selesai'?'selected':'' }}>Selesai</option>
                </select>
            </div>

            <div class="form-group">
                <label><i class="fas fa-comment-dots"></i> Feedback</label>
                <textarea name="feedback" placeholder="Berikan feedback untuk siswa..." rows="6">{{ $aspirasi->feedback }}</textarea>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>

<script>
// Character counter for feedback
document.querySelector('textarea').addEventListener('input', function() {
    const charCount = document.createElement('div');
    charCount.className = 'char-count';
    
    if (!this.parentElement.querySelector('.char-count')) {
        this.parentElement.appendChild(charCount);
    }
    
    const counter = this.parentElement.querySelector('.char-count');
    counter.textContent = `${this.value.length}/500 karakter`;
    
    if (this.value.length > 500) {
        counter.style.color = '#ef476f';
    } else {
        counter.style.color = '#6c757d';
    }
});

// Trigger initial count
document.querySelector('textarea').dispatchEvent(new Event('input'));
</script>
</body>
</html>