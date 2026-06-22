<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kitab Studio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
        }

        /* Animated background elements */
        .bg-decoration {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        .decoration-blob {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 8s ease-in-out infinite;
        }

        .blob1 {
            width: 400px;
            height: 400px;
            background: #fff;
            top: -100px;
            left: -100px;
        }

        .blob2 {
            width: 300px;
            height: 300px;
            background: #fff;
            bottom: -50px;
            right: -50px;
            animation-delay: 3s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(30px); }
        }

        /* Main Container */
        .login-container {
            display: flex;
            width: 100%;
            height: 100vh;
            position: relative;
            z-index: 1;
        }

        /* Left Section */
        .login-left {
            width: 50%;
            height: 100%;
            background: linear-gradient(135deg, #0f766e 0%, #14b8a6 50%, #2dd4bf 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><path d="M10 10 Q 25 15, 40 10 T 70 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></svg>');
            pointer-events: none;
        }

        .login-left-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }

        .login-left-content h1 {
            font-size: 3.5rem;
            font-weight: 800;
            color: #fff;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            margin-bottom: 2rem;
            animation: slideInLeft 0.8s ease-out;
        }

        .typewriter-text {
            font-size: 1.2rem;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.95);
            text-center;
            max-width: 400px;
            min-height: 100px;
            font-weight: 500;
        }

        .typewriter-text::after {
            content: '|';
            animation: blink 1s infinite;
            color: #fff;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes blink {
            0%, 49% { opacity: 1; }
            50%, 100% { opacity: 0; }
        }

        /* Right Section - Login Form */
        .login-right {
            width: 50%;
            height: 100%;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            position: relative;
        }

        .login-card {
            border: none;
            border-radius: 25px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            background: #fff;
            overflow: hidden;
            max-width: 450px;
            width: 100%;
            animation: slideInRight 0.8s ease-out;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #0f766e, #14b8a6, #2dd4bf);
        }

        .card-body {
            padding: 3rem 2.5rem;
        }

        .brand-section {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .brand-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #0f766e, #14b8a6);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.8rem;
            color: #fff;
            box-shadow: 0 10px 30px rgba(15, 118, 110, 0.3);
        }

        .brand {
            color: #0f766e;
            font-weight: 800;
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .brand-subtitle {
            color: #6b7280;
            font-size: 0.95rem;
            font-weight: 500;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            color: #1f2937;
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 0.7rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-control {
            height: 50px;
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            background: #f9fafb;
            font-size: 1rem;
            transition: all 0.3s ease;
            padding: 0.75rem 1rem;
        }

        .form-control:focus {
            border-color: #14b8a6;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.1);
            outline: none;
        }

        .form-control::placeholder {
            color: #9ca3af;
        }

        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #9ca3af;
            border: none;
            background: transparent;
            transition: all 0.3s ease;
            padding: 0.5rem;
        }

        .toggle-password:hover {
            color: #0f766e;
            transform: translateY(-50%) scale(1.15);
        }

        .btn-login {
            height: 50px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            background: linear-gradient(135deg, #0f766e, #14b8a6);
            color: #fff;
            transition: all 0.3s ease;
            font-size: 1rem;
            width: 100%;
            margin-top: 0.5rem;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(15, 118, 110, 0.3);
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Error States */
        .form-control.is-invalid {
            border-color: #dc2626;
        }

        .form-control.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
            border-color: #dc2626;
        }

        .text-danger {
            font-size: 0.875rem;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .login-left {
                width: 100%;
                display: none;
            }

            .login-right {
                width: 100%;
                background: linear-gradient(135deg, #0f766e 0%, #14b8a6 50%, #2dd4bf 100%);
            }

            .login-card {
                border-radius: 20px;
                max-width: 100%;
                width: 90%;
            }

            .card-body {
                padding: 2.5rem 2rem;
            }
        }

        @media (max-width: 768px) {
            .login-left {
                display: none;
            }

            .login-right {
                padding: 1.5rem;
            }

            .card-body {
                padding: 2rem 1.5rem;
            }

            .brand {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 576px) {
            .login-card {
                border-radius: 15px;
            }

            .card-body {
                padding: 1.5rem 1rem;
            }

            .brand {
                font-size: 1.3rem;
            }

            .typewriter-text {
                font-size: 1rem;
            }
        }

        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .btn-login:focus-visible {
            outline: 2px solid #0f766e;
            outline-offset: 2px;
        }
    </style>

</head>

<body>

    <div class="bg-decoration">
        <div class="decoration-blob blob1"></div>
        <div class="decoration-blob blob2"></div>
    </div>

    <div class="login-container">
        {{-- LEFT SECTION --}}
        <div class="login-left">
            <div class="login-left-content">
                <h1>
                    <i class="fas fa-book-quran me-2"></i>
                    Kitab Studio
                </h1>

                <p class="typewriter-text" id="typewriterText"></p>
            </div>
        </div>

        {{-- RIGHT SECTION --}}
        <div class="login-right">

            <div class="login-card">

                <div class="card-body">

                    <div class="brand-section">
                        <div class="brand-icon">
                            <i class="fas fa-book-quran"></i>
                        </div>
                        <h2 class="brand">Kitab Studio</h2>
                        <p class="brand-subtitle">Transformasi Dokumen Digital</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}" id="loginForm">
                        @csrf

                        <div class="form-group">
                            <label class="form-label" for="email">
                                <i class="fas fa-envelope" style="color: #14b8a6;"></i> Email
                            </label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                placeholder="nama@email.com" value="{{ old('email') }}" required>
                            @error('email')
                                <small class="text-danger d-block mt-2"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="password">
                                <i class="fas fa-lock" style="color: #14b8a6;"></i> Password
                            </label>
                            <div class="password-wrapper">
                                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                    placeholder="••••••••" required>
                                <button type="button" class="toggle-password" onclick="togglePassword()">
                                    <svg id="eye-open" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg id="eye-close" xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                                        style="display:none;">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <small class="text-danger d-block mt-2"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-login">
                            <i class="fas fa-arrow-right me-2"></i> Masuk
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Login Gagal',
                text: '{{ session('error') }}',
                confirmButtonColor: '#0f766e',
                confirmButtonText: 'Coba Lagi',
                allowOutsideClick: false
            });
        </script>
    @endif

    <script>
        // Typewriter effect
        const typewriterText = document.getElementById('typewriterText');
        const text = 'Ubah dokumen kitab menjadi format siap cetak dengan cepat, rapi dan otomatis.';
        let currentIndex = 0;

        function typeWriter() {
            if (currentIndex < text.length) {
                typewriterText.textContent += text.charAt(currentIndex);
                currentIndex++;
                const randomDelay = Math.random() * 100 + 50;
                setTimeout(typeWriter, randomDelay);
            }
        }

        // Start typewriter when page loads
        window.addEventListener('load', typeWriter);

        // Toggle password visibility
        function togglePassword() {
            const input = document.getElementById('password');
            const open = document.getElementById('eye-open');
            const close = document.getElementById('eye-close');

            if (input.type === 'password') {
                input.type = 'text';
                open.style.display = 'none';
                close.style.display = 'block';
            } else {
                input.type = 'password';
                open.style.display = 'block';
                close.style.display = 'none';
            }
        }
    </script>

</body>

</html>

