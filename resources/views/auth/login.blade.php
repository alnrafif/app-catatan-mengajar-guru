<x-guest-layout>

    <div class="login-page">

        <div class="brand-logo fixed top-6 left-6 z-10">
            @php
                $logoPath = \App\Models\Setting::get('school_logo');
                $logoUrl = $logoPath ? asset('storage/' . $logoPath) . '?v=' . time() : null;
                $appName = \App\Models\Setting::get('app_short_name', 'Admin Sekolah');
                $appDescription = \App\Models\Setting::get('school_description', 'Sistem Informasi');

                // Split app name untuk gradient effect
                $appNameParts = explode(' ', $appName, 2);
                $firstName = $appNameParts[0] ?? '';
                $secondName = $appNameParts[1] ?? '';
            @endphp
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 flex items-center justify-center">
                    @if($logoPath)
                        <img src="{{ $logoUrl }}" 
                             alt="Logo Sekolah" 
                             class="w-10 h-10 rounded-lg object-cover">
                    @else
                        <i class="fas fa-chalkboard-teacher text-2xl text-purple-400"></i>
                    @endif
                </div>
                <div class="text-left">
                    <h1 class="text-lg font-bold text-white">
                        @if($secondName)
                            <span class="text-white">{{ $firstName }}</span><span class="text-purple-400">{{ $secondName }}</span>
                        @else
                            <span class="text-white">{{ $firstName }}</span>
                        @endif
                    </h1>
                    <p class="text-xs text-gray-400">{{ $appDescription }}</p>
                </div>
            </div>
        </div>

        <div class="dark-mode-toggle fixed top-6 right-6 z-10">

            <button id="darkModeToggle" class="VPSwitch VPSwitchAppearance" type="button" role="switch" title="Switch to light theme" aria-checked="true">
                <span class="check">
                    <span class="icon">
                        <span class="vpi-sun sun"></span>
                        <span class="vpi-moon moon"></span>
                    </span>
                </span>
            </button>
        </div>

        <div class="right-panel">
            <div class="login-container">

                <div class="brand-logo text-center mb-6">
                    @php
                        $logoPath = \App\Models\Setting::get('school_logo');
                        $logoUrl = $logoPath ? asset('storage/' . $logoPath) . '?v=' . time() : null;
                        $appName = \App\Models\Setting::get('app_short_name', 'Admin Sekolah');
                        $appDescription = \App\Models\Setting::get('school_description', 'Sistem Informasi');

                        // Split app name untuk gradient effect
                        $appNameParts = explode(' ', $appName, 2);
                        $firstName = $appNameParts[0] ?? '';
                        $secondName = $appNameParts[1] ?? '';
                    @endphp
                    <div class="flex items-center justify-center space-x-3 mb-4">
                        <div class="w-12 h-12 flex items-center justify-center">
                            @if($logoPath)
                                <img src="{{ $logoUrl }}" 
                                     alt="Logo Sekolah" 
                                     class="w-12 h-12 rounded-lg object-cover">
                            @else
                                <i class="fas fa-chalkboard-teacher text-3xl text-purple-400"></i>
                            @endif
                        </div>
                        <div class="text-left">
                            <h1 class="text-2xl font-bold text-white">
                                @if($secondName)
                                    <span class="text-white">{{ $firstName }}</span><span class="text-purple-400">{{ $secondName }}</span>
                                @else
                                    <span class="text-white">{{ $firstName }}</span>
                                @endif
                            </h1>
                            <p class="text-sm text-gray-400">{{ $appDescription }}</p>
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <x-auth-session-status class="mb-4" :status="session('status')" />

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                    <div class="input-with-icon">
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="input-field"
                            placeholder="email@sekolah.id"
                            value="{{ old('email') }}"
                            required
                            autofocus
                        />
                        <i class="fas fa-envelope form-icon"></i>
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-with-icon">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="input-field"
                            placeholder="Masukkan password Anda"
                            required
                            autocomplete="current-password"
                        />
                        <i class="fas fa-lock form-icon"></i>
                        <button type="button" class="password-toggle">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="form-extras">
                    <div class="remember-me">
                        <input type="checkbox" id="remember" name="remember" checked />
                        <label for="remember">Ingat saya</label>
                    </div>

                    @if (Route::has('password.request'))
                        <div class="forgot-password">
                            <a href="{{ route('password.request') }}">Lupa password?</a>
                        </div>
                    @endif
                </div>

                <button type="submit" class="login-button">Masuk</button>

                <div class="demo-credentials">
                    <p class="demo-title">
                        <i class="fas fa-info-circle mr-2"></i>
                        Info Demo
                    </p>
                    <p class="demo-info">
                        Email: admin@sekolah.dev<br>
                        Password: password123
                    </p>
                </div>
                <div class="demo-credentials">
                    <p class="demo-title">
                        <i class="fas fa-info-circle mr-2"></i>
                        Info Demo
                    </p>
                    <p class="demo-info">
                        Email: bambang.sutrisno@sekolah.dev<br>
                        Password: password123
                    </p>
                </div>

                @if (Route::has('register'))
                    <div class="signup-link">
                        Belum punya akun? <a href="{{ route('register') }}">Daftar disini</a>
                    </div>
                @endif
                </form>
            </div>
        </div>
    </div>

    <style>
        /* Override untuk memastikan centering */
        .login-page {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            width: 100% !important;
            min-height: 100vh !important;
            padding: 2rem !important;
        }

        .right-panel {
            width: 100% !important;
            max-width: 480px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 0 !important;
            position: relative !important;
            overflow: hidden !important;
        }

        /* Fix untuk toggle button yang tidak bisa diklik */
        .dark-mode-toggle {
            pointer-events: auto !important;
        }

        .dark-mode-toggle button {
            pointer-events: auto !important;
            position: relative !important;
            z-index: 9999 !important;
        }

        /* Pastikan tidak ada overlay yang menutupi */
        .dark-mode-toggle * {
            pointer-events: auto !important;
        }

        /* Force VitePress toggle animation */
        .VPSwitch .check {
            transition: transform 0.25s cubic-bezier(0.3, 1.1, 0.4, 1) !important;
        }

        .dark .VPSwitch .check {
            transform: translateX(22px) !important;
        }

        .VPSwitch .vpi-sun {
            opacity: 1 !important;
            transition: opacity 0.25s ease !important;
        }

        .VPSwitch .vpi-moon {
            opacity: 0 !important;
            transition: opacity 0.25s ease !important;
        }

        .dark .VPSwitch .vpi-sun {
            opacity: 0 !important;
        }

        .dark .VPSwitch .vpi-moon {
            opacity: 1 !important;
        }

        /* Background dan Form Container Styling - Override MAXIMAL */
        html, body {
            background-color: #ffffff !important;
            transition: background-color 0.3s ease !important;
        }

        html.dark, body.dark {
            background-color: #0f172a !important;
        }

        /* Force override dengan specificity tinggi */
        html body, body html {
            background-color: #ffffff !important;
        }

        html.dark body, body.dark html {
            background-color: #0f172a !important;
        }

        /* Override background dari guest.blade.php */
        .background {
            display: none !important;
            visibility: hidden !important;
        }

        .noise {
            display: none !important;
            visibility: hidden !important;
        }

        .grid {
            display: none !important;
            visibility: hidden !important;
        }

        .gradient-sphere {
            display: none !important;
            visibility: hidden !important;
        }

        body::before {
            content: '' !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 100% !important;
            z-index: -2 !important;
            background: radial-gradient(circle at top right, #020617 0%, #0f172a 100%) !important;
            opacity: 0 !important;
            transition: opacity 0.3s ease !important;
            pointer-events: none !important;
        }

        body.dark::before {
            opacity: 1 !important;
        }

        /* Override body styles dari guest.blade.php dengan MAXIMUM specificity */
        html body {
            background-color: #ffffff !important;
            color: #1f2937 !important;
        }

        html.dark body {
            background-color: #0f172a !important;
            color: #f3f4f6 !important;
        }

        /* Additional override untuk memastikan */
        body {
            background-color: #ffffff !important;
            background-image: none !important;
            color: #1f2937 !important;
        }

        body.dark {
            background-color: #0f172a !important;
            background-image: none !important;
            color: #f3f4f6 !important;
        }

        /* Form Container dengan Adaptive Border */
        .login-container {
            width: 100%;
            max-width: 480px;
            padding: 2.5rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease !important;
            border: 2px solid #e5e7eb;
        }

        body.dark .login-container {
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 2px solid transparent;
        }

        .login-container::before {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: 22px;
            padding: 2px;
            background: linear-gradient(135deg, #4f46e5 0%, #000000 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
            z-index: 1;
        }

        body.dark .login-container::before {
            opacity: 1;
        }

        /* Text Colors untuk Light/Dark Mode - MAXIMUM specificity */
        html body .login-header h2,
        body .login-header h2 {
            color: #1e293b !important;
            transition: color 0.3s ease !important;
        }

        html.dark body .login-header h2,
        body.dark .login-header h2 {
            color: #ffffff !important;
        }

        html body .login-header p,
        body .login-header p {
            color: #64748b !important;
            transition: color 0.3s ease !important;
        }

        html.dark body .login-header p,
        body.dark .login-header p {
            color: #94a3b8 !important;
        }

        /* Form Elements - MAXIMUM specificity */
        html body .form-group label,
        body .form-group label {
            color: #374151 !important;
            transition: color 0.3s ease !important;
        }

        html.dark body .form-group label,
        body.dark .form-group label {
            color: #e2e8f0 !important;
        }

        html body .input-field,
        body .input-field {
            background: rgba(255, 255, 255, 0.8) !important;
            border: 1px solid #e5e7eb !important;
            color: #1f2937 !important;
            transition: all 0.3s ease !important;
        }

        html.dark body .input-field,
        body.dark .input-field {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
        }

        html body .input-field::placeholder,
        body .input-field::placeholder {
            color: #9ca3af !important;
        }

        html.dark body .input-field::placeholder,
        body.dark .input-field::placeholder {
            color: #6b7280 !important;
        }

        html body .input-field:focus,
        body .input-field:focus {
            border-color: #4f46e5 !important;
            background: rgba(255, 255, 255, 0.9) !important;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1) !important;
        }

        html.dark body .input-field:focus,
        body.dark .input-field:focus {
            border-color: #6366f1 !important;
            background: rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1) !important;
        }

        html body .form-icon,
        body .form-icon {
            color: #6b7280 !important;
            transition: color 0.3s ease !important;
        }

        html.dark body .form-icon,
        body.dark .form-icon {
            color: #9ca3af !important;
        }

        html body .input-field:focus + .form-icon,
        body .input-field:focus + .form-icon {
            color: #4f46e5 !important;
        }

        html.dark body .input-field:focus + .form-icon,
        body.dark .input-field:focus + .form-icon {
            color: #6366f1 !important;
        }

        /* Checkbox dan Remember Me */
        html body .remember-me input[type="checkbox"],
        body .remember-me input[type="checkbox"] {
            appearance: none !important;
            width: 18px !important;
            height: 18px !important;
            border: 1px solid #d1d5db !important;
            border-radius: 5px !important;
            background-color: #ffffff !important;
            cursor: pointer !important;
            position: relative !important;
            transition: all 0.3s ease !important;
        }

        html.dark body .remember-me input[type="checkbox"],
        body.dark .remember-me input[type="checkbox"] {
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            background-color: rgba(255, 255, 255, 0.05) !important;
        }

        html body .remember-me input[type="checkbox"]:checked,
        body .remember-me input[type="checkbox"]:checked {
            background-color: #4f46e5 !important;
            border-color: #4f46e5 !important;
        }

        html.dark body .remember-me input[type="checkbox"]:checked,
        body.dark .remember-me input[type="checkbox"]:checked {
            background-color: #6366f1 !important;
            border-color: #6366f1 !important;
        }

        html body .remember-me input[type="checkbox"]:checked::after,
        body .remember-me input[type="checkbox"]:checked::after {
            content: "" !important;
            position: absolute !important;
            width: 5px !important;
            height: 10px !important;
            border-right: 2px solid white !important;
            border-bottom: 2px solid white !important;
            top: 50% !important;
            left: 50% !important;
            transform: translate(-50%, -60%) rotate(45deg) !important;
        }

        html body .remember-me label,
        body .remember-me label {
            color: #6b7280 !important;
            transition: color 0.3s ease !important;
        }

        html.dark body .remember-me label,
        body.dark .remember-me label {
            color: #9ca3af !important;
        }

        /* Password Toggle Button */
        html body .password-toggle,
        body .password-toggle {
            color: #6b7280 !important;
            transition: color 0.3s ease !important;
        }

        html.dark body .password-toggle,
        body.dark .password-toggle {
            color: #9ca3af !important;
        }

        html body .password-toggle:hover,
        body .password-toggle:hover {
            color: #4f46e5 !important;
        }

        html.dark body .password-toggle:hover,
        body.dark .password-toggle:hover {
            color: #6366f1 !important;
        }

        /* Tombol Login */
        html body .login-button,
        body .login-button {
            background: linear-gradient(to right, #4f46e5, #4338ca) !important;
            border: none !important;
            color: #ffffff !important;
            transition: all 0.3s ease !important;
        }

        html.dark body .login-button,
        body.dark .login-button {
            background: linear-gradient(to right, #6366f1, #4f46e5) !important;
        }

        html body .login-button:hover,
        body .login-button:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3) !important;
        }

        html.dark body .login-button:hover,
        body.dark .login-button:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3) !important;
        }

        /* Error Messages */
        html body .text-red-600,
        body .text-red-600 {
            color: #ef4444 !important;
        }

        html.dark body .text-red-600,
        body.dark .text-red-600 {
            color: #f87171 !important;
        }

        /* Success Messages */
        html body .text-green-600,
        body .text-green-600 {
            color: #10b981 !important;
            background: rgba(16, 185, 129, 0.1) !important;
            border: 1px solid rgba(16, 185, 129, 0.2) !important;
        }

        html.dark body .text-green-600,
        body.dark .text-green-600 {
            color: #34d399 !important;
            background: rgba(16, 185, 129, 0.15) !important;
            border: 1px solid rgba(16, 185, 129, 0.3) !important;
        }

        /* Override semua elemen yang mungkin konflik */
        .noise, .grid, .gradient-sphere {
            display: none !important;
        }

        /* Memastikan login page background berubah */
        .login-page {
            background-color: transparent !important;
        }

        /* Override text colors untuk body */
        body {
            color: #1f2937 !important;
        }

        body.dark {
            color: #f3f4f6 !important;
        }

        /* Override untuk semua text elements */
        h1, h2, h3, h4, h5, h6, p, span, label {
            transition: color 0.3s ease !important;
        }

        body.dark h1, body.dark h2, body.dark h3, body.dark h4, body.dark h5, body.dark h6 {
            color: #ffffff !important;
        }

        body.dark p, body.dark span {
            color: #e5e7eb !important;
        }

        /* Logo dan Nama Aplikasi di pojok kiri atas - MAXIMUM specificity */
        html body .brand-logo h1,
        body .brand-logo h1 {
            color: #1f2937 !important;
            transition: color 0.3s ease !important;
        }

        html.dark body .brand-logo h1,
        body.dark .brand-logo h1 {
            color: #ffffff !important;
        }

        html body .brand-logo p,
        body .brand-logo p {
            color: #6b7280 !important;
            transition: color 0.3s ease !important;
        }

        html.dark body .brand-logo p,
        body.dark .brand-logo p {
            color: #9ca3af !important;
        }

        /* Nama aplikasi di dalam form - MAXIMUM specificity */
        html body .brand-logo .text-white,
        body .brand-logo .text-white {
            color: #1f2937 !important;
            transition: color 0.3s ease !important;
        }

        html.dark body .brand-logo .text-white,
        body.dark .brand-logo .text-white {
            color: #ffffff !important;
        }

        html body .brand-logo .text-purple-400,
        body .brand-logo .text-purple-400 {
            color: #4f46e5 !important;
            transition: color 0.3s ease !important;
        }

        html.dark body .brand-logo .text-purple-400,
        body.dark .brand-logo .text-purple-400 {
            color: #a78bfa !important;
        }

        html body .brand-logo .text-gray-400,
        body .brand-logo .text-gray-400 {
            color: #6b7280 !important;
            transition: color 0.3s ease !important;
        }

        html.dark body .brand-logo .text-gray-400,
        body.dark .brand-logo .text-gray-400 {
            color: #9ca3af !important;
        }

    </style>

    <script>
        // Password toggle functionality
        document
            .querySelector(".password-toggle")
            .addEventListener("click", function () {
                const passwordInput = document.getElementById("password");
                const type =
                    passwordInput.getAttribute("type") === "password" ? "text" : "password";
                passwordInput.setAttribute("type", type);

                const eyeIcon = this.querySelector("i");
                if (type === "text") {
                    eyeIcon.classList.remove("fa-eye");
                    eyeIcon.classList.add("fa-eye-slash");
                } else {
                    eyeIcon.classList.remove("fa-eye-slash");
                    eyeIcon.classList.add("fa-eye");
                }
            });

        // Dark mode toggle functionality - Global variable untuk mencegah duplikasi
        window.darkModeInitialized = false;

        function initDarkModeToggle() {
            if (window.darkModeInitialized) {
                console.log('Dark mode already initialized, skipping...');
                return;
            }

            window.darkModeInitialized = true;
            console.log('Initializing dark mode toggle...');

            // Dark Mode Toggle - VitePress Complete
            const darkModeToggle = document.getElementById('darkModeToggle');
            const html = document.documentElement;
            const body = document.body;

            // Function to apply theme
            function applyTheme(isDark) {
                console.log('Applying theme:', isDark ? 'dark' : 'light');

                if (isDark) {
                    html.classList.add('dark');
                    body.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                    if (darkModeToggle) {
                        darkModeToggle.setAttribute('aria-checked', 'true');
                        darkModeToggle.setAttribute('title', 'Switch to light theme');
                    }
                } else {
                    html.classList.remove('dark');
                    body.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                    if (darkModeToggle) {
                        darkModeToggle.setAttribute('aria-checked', 'false');
                        darkModeToggle.setAttribute('title', 'Switch to dark theme');
                    }
                }

                // Force browser repaint
                void html.offsetHeight;
                void body.offsetHeight;

                // Debug: Log current state
                console.log('Theme applied. HTML dark class:', html.classList.contains('dark'));
                console.log('Theme applied. Body dark class:', body.classList.contains('dark'));
                console.log('Body background:', window.getComputedStyle(body).backgroundColor);
            }

            // Check saved theme or system preference
            const savedTheme = localStorage.getItem('theme');
            console.log('Saved theme:', savedTheme);

            if (savedTheme === 'dark') {
                applyTheme(true);
            } else if (savedTheme === 'light') {
                applyTheme(false);
            } else {
                // Check system preference
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                console.log('System prefers dark:', prefersDark);
                applyTheme(prefersDark);
            }

            // Toggle dark mode on button click - hanya pasang satu listener
            if (darkModeToggle) {
                // Hapus semua event listener yang ada
                const newToggle = darkModeToggle.cloneNode(true);
                darkModeToggle.parentNode.replaceChild(newToggle, darkModeToggle);

                // Pasang event listener baru
                newToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    const currentIsDark = html.classList.contains('dark') || body.classList.contains('dark');
                    console.log('Before toggle - Current dark class:', currentIsDark);
                    console.log('Before toggle - HTML classes:', html.className);
                    console.log('Before toggle - Body classes:', body.className);

                    const newIsDark = !currentIsDark;
                    console.log('Toggling to:', newIsDark ? 'dark' : 'light');

                    applyTheme(newIsDark);

                    // Debug: Verify after apply
                    setTimeout(() => {
                        console.log('After toggle - HTML classes:', html.className);
                        console.log('After toggle - Body classes:', body.className);
                        console.log('After toggle - Body background:', window.getComputedStyle(body).backgroundColor);
                    }, 100);
                });

                console.log('Dark mode event listener attached successfully');
            } else {
                console.error('Dark mode toggle button not found!');
            }

            // Listen for system theme changes
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                if (!localStorage.getItem('theme')) {
                    applyTheme(e.matches);
                }
            });
        }

        // Initialize hanya sekali
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(initDarkModeToggle, 100); // Delay sedikit untuk memastikan DOM siap
        });
    </script>
</x-guest-layout>