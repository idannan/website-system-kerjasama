<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@isset($title){{ $title }}@else{{ 'Masuk — ' . config('app.name', 'Sistem Kerjasama') }}@endisset</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --kj-navy: #0A2A5E;
            --kj-cobalt: #1F5FD1;
            --kj-sky: #7FB0FF;
            --kj-amber: #FFB020;
            --kj-ink: #0E1A33;
            --kj-muted: #5A6784;
            --kj-line: #C9D3E6;
            --kj-paper: #F3F5FA;
            --kj-danger: #B42318;
            --kj-display: 'Bricolage Grotesque', 'Segoe UI', system-ui, sans-serif;
            --kj-body: 'Figtree', 'Segoe UI', system-ui, sans-serif;
        }

        .kj-body {
            margin: 0;
            font-family: var(--kj-body);
            color: var(--kj-ink);
            background: var(--kj-paper);
            -webkit-font-smoothing: antialiased;
        }

        .kj-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(0, 1fr);
        }

        /* ---------- Panel kiri ---------- */
        .kj-aside {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 2rem;
            padding: 3rem 3.5rem;
            background: var(--kj-navy);
            color: #fff;
            overflow: hidden;
        }

        .kj-brand {
            display: inline-block;
            align-self: flex-start;
            text-decoration: none;
        }
        .kj-brand img {
            display: block;
            height: 3.25rem;
            width: auto;
        }

        .kj-headline {
            max-width: 30rem;
            margin: 0;
            font-family: var(--kj-display);
            font-weight: 800;
            font-size: clamp(2rem, 3.4vw, 3.1rem);
            line-height: 1.08;
            letter-spacing: -.02em;
        }
        .kj-lead {
            max-width: 27rem;
            margin: 1rem 0 0;
            font-size: 1.0625rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, .78);
        }

        /* Diagram dua lingkaran */
        .kj-venn {
            margin-top: auto;
            width: 100%;
            max-height: 38vh;
        }
        .kj-venn text {
            font-family: var(--kj-body);
            font-weight: 600;
            font-size: 22px;
        }

        /* Satu momen animasi saja: dua lingkaran bertemu, irisan menyala */
        .kj-venn .kj-c-left  { animation: kj-from-left 1.1s cubic-bezier(.2, .8, .2, 1) both; }
        .kj-venn .kj-c-right { animation: kj-from-right 1.1s cubic-bezier(.2, .8, .2, 1) both; }
        .kj-venn .kj-lens    { animation: kj-lens-on .5s ease-out 1s both; }
        @keyframes kj-from-left  { from { transform: translateX(-90px); opacity: 0; } to { transform: none; opacity: 1; } }
        @keyframes kj-from-right { from { transform: translateX(90px);  opacity: 0; } to { transform: none; opacity: 1; } }
        @keyframes kj-lens-on    { from { opacity: 0; } to { opacity: 1; } }

        .kj-copy {
            margin: 0;
            font-size: .8125rem;
            color: rgba(255, 255, 255, .6);
        }

        /* ---------- Panel kanan ---------- */
        .kj-main {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1.5rem;
        }
        .kj-panel {
            width: 100%;
            max-width: 25rem;
        }

        /* ---------- Responsif ---------- */
        @media (max-width: 960px) {
            .kj-shell { grid-template-columns: 1fr; grid-template-rows: auto 1fr; }
            .kj-aside { padding: 1.25rem 1.5rem; gap: 0; }
            .kj-brand img { height: 2.5rem; }
            .kj-headline, .kj-lead, .kj-venn, .kj-copy { display: none; }
            .kj-main { align-items: flex-start; padding-top: 2.5rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            .kj-venn .kj-c-left,
            .kj-venn .kj-c-right,
            .kj-venn .kj-lens { animation: none; }
        }
    </style>
</head>
<body class="kj-body">
    <div class="kj-shell">

        <!-- Panel branding (kiri) -->
        <aside class="kj-aside">
            <a href="{{ route('beranda') }}" class="kj-brand">
                <img src="{{ asset('images/logo.png.webp') }}" alt="SMK Kosgoro '78 — Hubinas &amp; BKK">
            </a>

            <div>
                <h1 class="kj-headline">Kerja sama yang tercatat, bukan sekadar janji.</h1>
                <p class="kj-lead">MoU, program, dan rekrutmen siswa dalam satu catatan yang bisa dipantau sekolah dan industri.</p>
            </div>

            <!-- Sekolah + Industri = Kerjasama -->
            <svg class="kj-venn" viewBox="0 0 600 440" role="img" aria-label="Dua lingkaran, Sekolah dan Industri, beririsan menjadi Kerjasama" preserveAspectRatio="xMidYMid meet">
                <defs>
                    <clipPath id="kj-clip-left"><circle cx="210" cy="220" r="190"/></clipPath>
                </defs>

                <circle class="kj-c-left" cx="210" cy="220" r="190" fill="rgba(255,255,255,.05)" stroke="rgba(255,255,255,.55)" stroke-width="1.5"/>
                <circle class="kj-c-right" cx="390" cy="220" r="190" fill="rgba(127,176,255,.18)" stroke="#7FB0FF" stroke-width="1.5"/>

                <!-- Irisan -->
                <g class="kj-lens" clip-path="url(#kj-clip-left)">
                    <circle cx="390" cy="220" r="190" fill="#FFB020"/>
                </g>

                <text x="125" y="226" text-anchor="middle" fill="#fff">Sekolah</text>
                <text x="475" y="226" text-anchor="middle" fill="#fff">Industri</text>
                <text class="kj-lens" x="300" y="226" text-anchor="middle" fill="#0A2A5E" style="font-weight:700">Kerjasama</text>
            </svg>

            <p class="kj-copy">&copy; {{ date('Y') }} BKK SMK Kosgoro '78. Seluruh hak cipta dilindungi.</p>
        </aside>

        <!-- Formulir (kanan) -->
        <main class="kj-main">
            <div class="kj-panel">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>