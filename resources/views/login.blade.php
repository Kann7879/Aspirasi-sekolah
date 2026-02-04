<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Aspirasi Sekolah</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <!-- Header -->
        <div class="login-header">
            <h1><i class="fas fa-graduation-cap"></i> Sistem Aspirasi Sekolah</h1>
            <p>Masuk dengan akun Anda</p>
        </div>

        <!-- Error Message -->
        @if(session('error'))
        <div class="error-message">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
        @endif

        <!-- Login Form -->
        <form method="POST" action="/login" class="login-form" id="loginForm">
            @csrf
            
            <div class="form-group">
                <label for="email">
                    <i class="fas fa-envelope"></i> Email
                </label>
                <input type="email" 
                       name="email" 
                       id="email" 
                       placeholder="Email siswa atau admin" 
                       class="form-input"
                       required
                       autofocus
                       value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label for="password">
                    <i class="fas fa-lock"></i> Password
                </label>
                <input type="password" 
                       name="password" 
                       id="password" 
                       placeholder="Password" 
                       class="form-input"
                       required>
            </div>

            <button type="submit" class="login-btn" id="loginBtn">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>
        
        <!-- Info -->
        <div class="info-box">
            <i class="fas fa-info-circle"></i>
            <div class="info-content">
                <p><strong>Siswa:</strong> gunakan email siswa untuk mengirim aspirasi</p>
                <p><strong>Admin:</strong> gunakan email admin untuk mengelola aspirasi</p>
            </div>
        </div>
    </div>

    <script>
        // Auto focus on email field
        document.getElementById('email').focus();
        
        // Auto-hide error message after 5 seconds
        @if(session('error'))
        setTimeout(() => {
            const errorMsg = document.querySelector('.error-message');
            if (errorMsg) {
                errorMsg.style.opacity = '0';
                errorMsg.style.transition = 'opacity 0.3s';
                setTimeout(() => errorMsg.remove(), 300);
            }
        }, 5000);
        @endif
        
        // Loading state for login button
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('loginBtn');
            btn.classList.add('loading');
            btn.disabled = true;
            
            setTimeout(() => {
                if (!btn.disabled) {
                    btn.classList.remove('loading');
                }
            }, 2000);
        });
        
        // Re-enable button if form has validation errors
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('loginBtn');
            if (btn.disabled) {
                btn.classList.remove('loading');
                btn.disabled = false;
            }
        });
    </script>
</body>
</html>