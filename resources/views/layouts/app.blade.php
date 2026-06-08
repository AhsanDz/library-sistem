<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Beranda' }} — Sistem Peminjaman Buku Perpustakaan</title>

    {{-- Typography: Fraunces (display serif) + Plus Jakarta Sans (body) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --color-primary: #0f766e;
            --color-primary-hover: #115e59;
            --color-primary-soft: #ccfbf1;
            --color-bg: #faf9f6;
            --color-surface: #ffffff;
            --color-border: #e7e5dc;
            --color-text: #1c1917;
            --color-text-muted: #78716c;
            --font-display: 'Fraunces', ui-serif, Georgia, serif;
            --font-body: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }
        body {
            font-family: var(--font-body);
            background-color: var(--color-bg);
            color: var(--color-text);
            background-image:
                radial-gradient(at 20% 0%, rgba(15, 118, 110, 0.04) 0px, transparent 50%),
                radial-gradient(at 80% 100%, rgba(202, 138, 4, 0.03) 0px, transparent 50%);
            background-attachment: fixed;
        }
        .font-display { font-family: var(--font-display); font-feature-settings: "ss01", "ss02"; }
        .text-primary { color: var(--color-primary); }
        .bg-primary { background-color: var(--color-primary); }
        .bg-primary-soft { background-color: var(--color-primary-soft); }
        .border-primary { border-color: var(--color-primary); }
        .hover\:bg-primary-hover:hover { background-color: var(--color-primary-hover); }
        .focus\:ring-primary:focus { --tw-ring-color: var(--color-primary); }
    </style>
</head>
<body class="min-h-screen antialiased">
    <div class="min-h-screen flex flex-col">
        @include('layouts.navigation')

        @isset($header)
            <header class="bg-white/60 backdrop-blur-sm border-b border-stone-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    {{ $header }}
                </div>
            </header>
        @endisset

        {{-- Flash messages --}}
        @if (session('success') || session('error') || session('info'))
            <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-6">
                @if (session('success'))
                    <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-start gap-3">
                        <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 flex items-start gap-3">
                        <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                @if (session('info'))
                    <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 flex items-start gap-3">
                        <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif
            </div>
        @endif

        <main class="flex-1">
            {{ $slot }}
        </main>

        <footer class="mt-16 border-t border-stone-200 bg-white/40 backdrop-blur-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-stone-500">
                <p>© {{ date('Y') }} Sistem Peminjaman Buku Perpustakaan. All rights reserved.</p>
                <div class="flex items-center gap-6">
                    <a href="#" class="hover:text-stone-900 transition">Panduan Pengguna</a>
                    <a href="#" class="hover:text-stone-900 transition">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-stone-900 transition">Kontak Pustakawan</a>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
