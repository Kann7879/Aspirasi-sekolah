<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Aspirasi - Sistem Aspirasi Sekolah</title>
    <link rel="stylesheet" href="{{ asset('css/siswa/input.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="form-card">
            <!-- Header -->
            <div class="form-header">
                <h1><i class="fas fa-lightbulb"></i> Kirim Aspirasi Baru</h1>
                <p>Sampaikan ide, saran, atau masukan untuk kemajuan sekolah</p>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="error-alert">
                    <p><strong><i class="fas fa-exclamation-triangle"></i> Perhatikan kesalahan berikut:</strong></p>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="/siswa/aspirasi" class="aspirasi-form">
                @csrf

                <div class="form-group">
                    <label for="judul">
                        <i class="fas fa-pencil-alt"></i> Judul Aspirasi
                    </label>
                    <input type="text" 
                           name="judul" 
                           id="judul" 
                           placeholder="Contoh: Usulan Perbaikan Fasilitas Lab Komputer" 
                           value="{{ old('judul') }}"
                           class="form-input"
                           required>
                </div>

                <div class="form-group">
                    <label for="isi">
                        <i class="fas fa-comment-dots"></i> Isi Aspirasi
                    </label>
                    <textarea name="isi" 
                              id="isi" 
                              placeholder="Tuliskan aspirasi Anda secara detail dan jelas..." 
                              class="form-textarea"
                              rows="6"
                              maxlength="1000"
                              required>{{ old('isi') }}</textarea>
                    <div class="char-counter" id="charCount">0/1000 karakter</div>
                </div>

                <div class="form-group">
                    <label for="kategori_id">
                        <i class="fas fa-filter"></i> Kategori
                    </label>
                    <select name="kategori_id" id="kategori_id" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->ket_kategori ?? $k->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-paper-plane"></i> Kirim Aspirasi
                </button>
            </form>

            <!-- Navigation -->
            <div class="nav-links">
                <a href="/siswa/dashboard" class="nav-link">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
                <a href="/siswa/aspirasi" class="nav-link">
                    <i class="fas fa-list"></i> Lihat Aspirasi Saya
                </a>
            </div>
        </div>
    </div>

    <script>
        // Auto-focus on first input
        document.getElementById('judul').focus();
        
        // Character counter for textarea
        const textarea = document.getElementById('isi');
        const charCount = document.getElementById('charCount');
        
        function updateCharCount() {
            const length = textarea.value.length;
            charCount.textContent = `${length}/1000 karakter`;
            
            if (length > 1000) {
                charCount.classList.add('warning');
            } else {
                charCount.classList.remove('warning');
            }
        }
        
        textarea.addEventListener('input', updateCharCount);
        updateCharCount(); // Initial count
        
        // Form validation
        document.querySelector('.aspirasi-form').addEventListener('submit', function(e) {
            const textarea = document.getElementById('isi');
            if (textarea.value.length > 1000) {
                e.preventDefault();
                alert('Isi aspirasi maksimal 1000 karakter!');
                textarea.focus();
            }
        });
    </script>
</body>
</html>