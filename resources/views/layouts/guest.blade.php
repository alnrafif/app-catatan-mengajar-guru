<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Kegiatan Guru') }}</title>

        @php
            $logoPath = \App\Models\Setting::get('school_logo');
            if ($logoPath) {
                $faviconUrl = asset('storage/' . $logoPath) . '?v=' . time();
            } else {
                $faviconUrl = asset('favicon-default.png') . '?v=' . time();
            }
        @endphp
        <link rel="icon" type="image/png" sizes="32x32" href="{{ $faviconUrl }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ $faviconUrl }}">
        <link rel="apple-touch-icon" href="{{ $faviconUrl }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link
            href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
            rel="stylesheet"
        />
        <link
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
            rel="stylesheet"
        />

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <link rel="stylesheet" href="{{ asset('css/vitepress-switch.css') }}">

        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, sans-serif;
            }

            :root {
                --primary: #6366f1;
                --primary-light: #818cf8;
                --primary-dark: #4f46e5;
                --accent: #10b981;
                --dark: #0f172a;
                --darker: #020617;
                --light: #f1f5f9;
                --white: #ffffff;
                --gray-100: #f3f4f6;
                --gray-200: #e5e7eb;
                --gray-300: #d1d5db;
                --gray-400: #9ca3af;
                --gray-500: #6b7280;
                --text-dark: #1e293b;
                --text-light: #64748b;
                --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
                --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
                --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
                --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
                --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                --ease-out-expo: cubic-bezier(0.19, 1, 0.22, 1);
            }

            body {
                background-color: var(--dark);
                display: flex;
                color: var(--text-light);
                font-size: 16px;
                line-height: 1.5;
                position: relative;
                overflow-x: hidden;
            }

            /* Animated Background */
            .background {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                z-index: -2;
                background: radial-gradient(circle at top right, var(--darker) 0%, var(--dark) 100%);
                overflow: hidden;
            }

            .noise {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 250 250' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.05'/%3E%3C/svg%3E");
                z-index: -1;
                opacity: 0.3;
            }

            .grid {
                position: absolute;
                width: 100%;
                height: 100%;
                background-size: 40px 40px;
                background-image: linear-gradient(to right, rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                    linear-gradient(to bottom, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
                z-index: -1;
            }

            .gradient-sphere {
                position: absolute;
                border-radius: 50%;
                filter: blur(60px);
            }

            .sphere-1 {
                width: 400px;
                height: 400px;
                top: -100px;
                right: -100px;
                background: radial-gradient(circle at center, rgba(99, 102, 241, 0.15), rgba(99, 102, 241, 0) 70%);
                animation: float 20s ease-in-out infinite alternate;
            }

            .sphere-2 {
                width: 300px;
                height: 300px;
                bottom: -50px;
                left: -100px;
                background: radial-gradient(circle at center, rgba(16, 185, 129, 0.1), rgba(16, 185, 129, 0) 70%);
                animation: float 25s ease-in-out infinite alternate-reverse;
            }

            @keyframes float {
                0% { transform: translate(0, 0) scale(1); }
                50% { transform: translate(-5%, 5%) scale(1.1); }
                100% { transform: translate(5%, -5%) scale(0.9); }
            }

            /* Main Layout */
            .login-page {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                width: 100%;
                min-height: 100vh;
                padding: 2rem;
            }

            .left-panel {
                display: none;
            }

            .right-panel {
                width: 100%;
                max-width: 480px;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 0;
                position: relative;
                overflow: hidden;
            }

            @media (max-width: 1100px) {
                .login-page {
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                }

                .left-panel {
                    display: none;
                }

                .right-panel {
                    width: 100%;
                    max-width: 480px;
                    padding: 0;
                }
            }

            /* Brand Logo & Header */
            .brand {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                margin-bottom: 1rem;
            }

            .logo {
                width: 42px;
                height: 42px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 10px;
                background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
                color: var(--white);
                font-weight: 700;
                font-size: 1.25rem;
                position: relative;
                overflow: hidden;
            }

            .logo::before {
                content: "";
                position: absolute;
                top: -50%;
                left: -50%;
                width: 200%;
                height: 200%;
                background: linear-gradient(to bottom right, rgba(255, 255, 255, 0) 0%, rgba(255, 255, 255, 0.1) 50%, rgba(255, 255, 255, 0) 100%);
                transform: rotate(45deg);
                animation: shine 6s infinite;
            }

            @keyframes shine {
                0% { top: -100%; left: -100%; }
                20% { top: 100%; left: 100%; }
                100% { top: 100%; left: 100%; }
            }

            .logo-text {
                font-size: 1.5rem;
                font-weight: 700;
                background: linear-gradient(to right, var(--white), var(--gray-300));
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }

            .intro-text {
                margin-top: 3rem;
                margin-bottom: 2rem;
                max-width: 480px;
            }

            .intro-text h1 {
                font-size: 3rem;
                font-weight: 700;
                line-height: 1.2;
                margin-bottom: 1.25rem;
                background: linear-gradient(to right, var(--white), var(--gray-300));
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }

            .intro-text p {
                font-size: 1.125rem;
                font-weight: 400;
                line-height: 1.6;
                color: var(--gray-400);
            }

            .features {
                display: flex;
                flex-direction: column;
                gap: 1.25rem;
                margin-bottom: 2rem;
            }

            .feature {
                display: flex;
                align-items: center;
                gap: 1rem;
            }

            .feature-icon {
                width: 36px;
                height: 36px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: 10px;
                background: rgba(99, 102, 241, 0.1);
                color: var(--primary-light);
            }

            .feature-text {
                font-size: 1rem;
                font-weight: 500;
                color: var(--gray-300);
            }

            /* Footer */
            .footer {
                display: flex;
                justify-content: space-between;
                align-items: center;
                font-size: 0.875rem;
                color: var(--gray-500);
                margin-top: auto;
                padding-top: 2rem;
            }

            .footer nav ul {
                display: flex;
                list-style: none;
                gap: 1.5rem;
            }

            .footer nav a {
                color: var(--gray-400);
                text-decoration: none;
                transition: var(--transition);
            }

            .footer nav a:hover {
                color: var(--white);
            }

            /* Login Form */
            .login-container {
                width: 100%;
                max-width: 480px;
                padding: 2.5rem;
                background: rgba(15, 23, 42, 0.4);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border-radius: 24px;
                border: 1px solid rgba(255, 255, 255, 0.05);
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
                animation: slideUp 0.8s var(--ease-out-expo) forwards;
                transform: translateY(30px);
                opacity: 0;
                overflow: hidden;
                position: relative;
            }

            .login-container::before {
                content: "";
                position: absolute;
                inset: 0;
                border-radius: 24px;
                padding: 1px;
                background: linear-gradient(to bottom right, rgba(99, 102, 241, 0.6), rgba(16, 185, 129, 0.1), rgba(99, 102, 241, 0));
                -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                -webkit-mask-composite: xor;
                mask-composite: exclude;
                pointer-events: none;
            }

            @keyframes slideUp {
                0% { transform: translateY(30px); opacity: 0; }
                100% { transform: translateY(0); opacity: 1; }
            }

            /* Login header */
            .login-header {
                margin-bottom: 2.5rem;
                text-align: left;
            }

            .login-header h2 {
                font-size: 2rem;
                margin-bottom: 0.75rem;
                color: var(--white);
                font-weight: 700;
            }

            .login-header p {
                color: var(--gray-400);
                font-size: 1rem;
            }

            .tabs {
                display: flex;
                gap: 1rem;
                margin-bottom: 2rem;
                position: relative;
            }

            .tab {
                padding: 0.5rem 1rem;
                border-radius: 8px;
                font-weight: 500;
                color: var(--gray-400);
                cursor: pointer;
                transition: var(--transition);
                background: transparent;
                border: none;
                font-size: 0.95rem;
                position: relative;
                z-index: 2;
            }

            .tab.active {
                color: var(--white);
            }

            .tab-bg {
                position: absolute;
                height: 100%;
                border-radius: 8px;
                background: rgba(255, 255, 255, 0.05);
                transition: var(--transition);
                left: 0;
                top: 0;
                width: 110px;
                z-index: 1;
            }

            /* Form elements */
            .form-group {
                margin-bottom: 1.75rem;
                position: relative;
            }

            .form-group label {
                display: block;
                margin-bottom: 0.75rem;
                font-size: 0.95rem;
                color: var(--gray-300);
                font-weight: 500;
            }

            .input-with-icon {
                position: relative;
            }

            .form-icon {
                position: absolute;
                left: 16px;
                top: 50%;
                transform: translateY(-50%);
                color: var(--gray-500);
                pointer-events: none;
                transition: var(--transition);
            }

            .input-field {
                width: 100%;
                padding: 0.95rem 1rem 0.95rem 2.8rem;
                background: rgba(255, 255, 255, 0.03);
                border: 1px solid rgba(255, 255, 255, 0.07);
                border-radius: 14px;
                color: var(--white);
                font-size: 0.95rem;
                transition: var(--transition);
                outline: none;
            }

            .input-field:focus {
                border-color: var(--primary);
                background: rgba(255, 255, 255, 0.05);
                box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            }

            .input-field:focus + .form-icon {
                color: var(--primary-light);
            }

            .input-field::placeholder {
                color: var(--gray-500);
                opacity: 0.7;
            }

            .password-toggle {
                position: absolute;
                right: 16px;
                top: 50%;
                transform: translateY(-50%);
                background: none;
                border: none;
                cursor: pointer;
                color: var(--gray-500);
                display: flex;
                align-items: center;
                justify-content: center;
                transition: var(--transition);
            }

            .password-toggle:hover {
                color: var(--primary-light);
            }

            /* Remember me & Forgot password */
            .form-extras {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 2rem;
            }

            .remember-me {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .remember-me input[type="checkbox"] {
                appearance: none;
                width: 18px;
                height: 18px;
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 5px;
                background-color: rgba(255, 255, 255, 0.03);
                cursor: pointer;
                position: relative;
                transition: var(--transition);
            }

            .remember-me input[type="checkbox"]:checked {
                background-color: var(--primary);
                border-color: var(--primary);
            }

            .remember-me input[type="checkbox"]:checked::after {
                content: "";
                position: absolute;
                width: 5px;
                height: 10px;
                border-right: 2px solid white;
                border-bottom: 2px solid white;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -60%) rotate(45deg);
            }

            .remember-me label {
                font-size: 0.85rem;
                color: var(--gray-400);
                cursor: pointer;
            }

            .forgot-password a {
                color: var(--gray-400);
                font-size: 0.85rem;
                text-decoration: none;
                transition: var(--transition);
                font-weight: 500;
            }

            .forgot-password a:hover {
                color: var(--primary-light);
            }

            /* Login Button */
            .login-button {
                width: 100%;
                padding: 1rem;
                background: linear-gradient(to right, var(--primary), var(--primary-dark));
                border: none;
                border-radius: 14px;
                color: var(--white);
                font-size: 1rem;
                font-weight: 600;
                cursor: pointer;
                transition: var(--transition);
                margin-bottom: 2rem;
                position: relative;
                overflow: hidden;
                z-index: 1;
            }

            .login-button::before {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(to right, var(--primary-dark), var(--primary));
                z-index: -1;
                transition: opacity 0.5s ease;
                opacity: 0;
            }

            .login-button:hover::before {
                opacity: 1;
            }

            .login-button:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
            }

            .login-button:active {
                transform: translateY(0);
            }

            /* Demo Credentials */
            .demo-credentials {
                padding: 1rem;
                background: rgba(59, 130, 246, 0.1);
                border: 1px solid rgba(59, 130, 246, 0.2);
                border-radius: 12px;
                margin-bottom: 2rem;
            }

            .demo-title {
                font-size: 0.85rem;
                color: var(--gray-300);
                margin-bottom: 0.5rem;
            }

            .demo-info {
                font-size: 0.75rem;
                color: var(--gray-400);
                line-height: 1.4;
            }

            .signup-link {
                text-align: center;
                font-size: 0.95rem;
                color: var(--gray-400);
            }

            .signup-link a {
                color: var(--primary-light);
                text-decoration: none;
                font-weight: 600;
                transition: var(--transition);
            }

            .signup-link a:hover {
                text-decoration: underline;
            }

            /* Responsive Styles */
            @media (max-width: 1100px) {
                .intro-text h1 {
                    font-size: 2.25rem;
                }

                .features {
                    flex-direction: row;
                    flex-wrap: wrap;
                    margin-bottom: 1rem;
                }

                .feature {
                    width: calc(50% - 0.5rem);
                }

                .footer {
                    padding-top: 1rem;
                }
            }

            @media (max-width: 768px) {
                .login-container {
                    padding: 2rem;
                }

                .login-header h2 {
                    font-size: 1.75rem;
                }

                .intro-text {
                    margin-top: 1.5rem;
                    margin-bottom: 1.5rem;
                }

                .intro-text p {
                    font-size: 1rem;
                }

                .footer {
                    flex-direction: column;
                    gap: 1rem;
                    align-items: flex-start;
                }
            }

            @media (max-width: 640px) {
                .features {
                    flex-direction: column;
                }

                .feature {
                    width: 100%;
                }

                .form-extras {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 1rem;
                }

                .login-container {
                    padding: 1.75rem;
                }

                .login-header h2 {
                    font-size: 1.5rem;
                }

                .footer nav ul {
                    flex-wrap: wrap;
                    gap: 1rem 1.5rem;
                }
            }

            /* Animations */
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }

            .fade-in {
                opacity: 0;
                animation: fadeIn 0.8s ease forwards;
            }

            .fade-in-1 { animation-delay: 0.2s; }
            .fade-in-2 { animation-delay: 0.4s; }
            .fade-in-3 { animation-delay: 0.6s; }
            .fade-in-4 { animation-delay: 0.8s; }

            /* Dark mode overrides */
            .dark .background {
                background: radial-gradient(circle at top right, #000000 0%, #0f172a 100%);
            }

            .dark .login-container {
                background: rgba(0, 0, 0, 0.6);
            }

            /* Error message styling */
            .text-red-600 {
                color: #ef4444 !important;
                font-size: 0.875rem;
                margin-top: 0.5rem;
            }

            /* Session status styling */
            .text-green-600 {
                color: #10b981 !important;
                font-size: 0.875rem;
                margin-bottom: 1rem;
                padding: 0.75rem;
                background: rgba(16, 185, 129, 0.1);
                border: 1px solid rgba(16, 185, 129, 0.2);
                border-radius: 8px;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        {{ $slot }}

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                console.log('DOM loaded, initializing dark mode...');

                // Dark Mode Toggle - VitePress Complete
                const darkModeToggle = document.getElementById('darkModeToggle');
                const html = document.documentElement;

                console.log('Elements found:', { darkModeToggle: !!darkModeToggle });

                // Function to apply theme
                function applyTheme(isDark) {
                    console.log('Applying theme:', isDark ? 'dark' : 'light');

                    if (isDark) {
                        html.classList.add('dark');
                        localStorage.setItem('theme', 'dark');
                        if (darkModeToggle) {
                            darkModeToggle.setAttribute('aria-checked', 'true');
                            darkModeToggle.setAttribute('title', 'Switch to light theme');
                        }
                        console.log('Dark mode enabled');
                    } else {
                        html.classList.remove('dark');
                        localStorage.setItem('theme', 'light');
                        if (darkModeToggle) {
                            darkModeToggle.setAttribute('aria-checked', 'false');
                            darkModeToggle.setAttribute('title', 'Switch to dark theme');
                        }
                        console.log('Light mode enabled');
                    }

                    // Force browser repaint
                    void html.offsetHeight;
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

                // Toggle dark mode on button click
                if (darkModeToggle) {
                    darkModeToggle.addEventListener('click', function(e) {
                        console.log('Dark mode button clicked');
                        e.preventDefault();
                        const isDark = html.classList.contains('dark');
                        console.log('Currently dark:', isDark, 'Toggling to:', !isDark);
                        applyTheme(!isDark);
                    });
                    console.log('Dark mode event listener attached');
                }

                // Listen for system theme changes
                window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                    if (!localStorage.getItem('theme')) {
                        applyTheme(e.matches);
                    }
                });
            });
        </script>
    </body>
</html>
