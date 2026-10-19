<x-guest-layout>
    <x-slot name="title">Masuk — Sistem Kerjasama</x-slot>

    <style>
        .kj-title {
            margin: 0;
            font-family: var(--kj-display);
            font-weight: 800;
            font-size: 2.5rem;
            line-height: 1.05;
            letter-spacing: -.02em;
            color: var(--kj-navy);
        }
        .kj-sub {
            margin: .5rem 0 0;
            font-size: 1rem;
            line-height: 1.5;
            color: var(--kj-muted);
        }

        .kj-form { margin-top: 2rem; display: grid; gap: 1.25rem; }

        .kj-field label {
            display: block;
            margin-bottom: .4rem;
            font-size: .9375rem;
            font-weight: 600;
            color: var(--kj-ink);
        }
        .kj-input-wrap { position: relative; }
        .kj-input {
            display: block;
            width: 100%;
            box-sizing: border-box;
            height: 3.25rem;
            padding: 0 1rem;
            font: 500 1rem var(--kj-body);
            color: var(--kj-ink);
            background: #fff;
            border: 1.5px solid var(--kj-line);
            border-radius: .75rem;
            transition: border-color .15s, box-shadow .15s;
        }
        .kj-input::placeholder { color: #9AA6BF; }
        .kj-input:hover { border-color: #9FB0D1; }
        .kj-input:focus {
            outline: none;
            border-color: var(--kj-cobalt);
            box-shadow: 0 0 0 4px rgba(31, 95, 209, .16);
        }
        .kj-input[aria-invalid="true"] { border-color: var(--kj-danger); }
        .kj-input.has-toggle { padding-right: 6.25rem; }

        .kj-toggle {
            position: absolute;
            top: 50%;
            right: .5rem;
            transform: translateY(-50%);
            padding: .4rem .65rem;
            font: 600 .8125rem var(--kj-body);
            color: var(--kj-cobalt);
            background: transparent;
            border: 0;
            border-radius: .5rem;
            cursor: pointer;
        }
        .kj-toggle:hover { background: rgba(31, 95, 209, .08); }
        .kj-toggle:focus-visible { outline: 2px solid var(--kj-cobalt); outline-offset: 1px; }

        .kj-alert {
            margin-top: 1.5rem;
            padding: .85rem 1rem;
            font-size: .9375rem;
            font-weight: 500;
            color: var(--kj-danger);
            background: #FEF1EF;
            border-left: 4px solid var(--kj-danger);
            border-radius: .25rem .75rem .75rem .25rem;
        }

        .kj-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .kj-check {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            font-size: .9375rem;
            color: var(--kj-ink);
            cursor: pointer;
        }
        .kj-check input {
            width: 1.15rem;
            height: 1.15rem;
            accent-color: var(--kj-cobalt);
        }
        .kj-link {
            font-size: .9375rem;
            font-weight: 600;
            color: var(--kj-cobalt);
            text-decoration: none;
        }
        .kj-link:hover { text-decoration: underline; text-underline-offset: 3px; }
        .kj-link:focus-visible,
        .kj-check input:focus-visible { outline: 2px solid var(--kj-cobalt); outline-offset: 3px; border-radius: 2px; }

        .kj-submit {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            height: 3.5rem;
            padding: 0 1.25rem 0 1.5rem;
            font: 700 1.0625rem var(--kj-body);
            color: #fff;
            background: var(--kj-navy);
            border: 0;
            border-radius: .75rem;
            cursor: pointer;
            transition: background .2s;
        }
        .kj-submit:hover { background: var(--kj-cobalt); }
        .kj-submit:focus-visible { outline: 3px solid var(--kj-amber); outline-offset: 3px; }
        .kj-submit:disabled { opacity: .7; cursor: wait; }

        /* Dua lingkaran kecil: bertemu saat tombol disentuh */
        .kj-submit svg circle { transition: transform .3s cubic-bezier(.2, .8, .2, 1); }
        .kj-submit:hover .kj-dot-l,
        .kj-submit:focus-visible .kj-dot-l { transform: translateX(4px); }
        .kj-submit:hover .kj-dot-r,
        .kj-submit:focus-visible .kj-dot-r { transform: translateX(-4px); }

        .kj-foot {
            margin: 2rem 0 0;
            padding-top: 1.25rem;
            font-size: .875rem;
            line-height: 1.55;
            color: var(--kj-muted);
            border-top: 1px solid var(--kj-line);
        }

        @media (prefers-reduced-motion: reduce) {
            .kj-submit svg circle, .kj-input, .kj-submit { transition: none; }
        }
    </style>

    <h1 class="kj-title">Masuk</h1>
    <p class="kj-sub">Pakai email yang didaftarkan administrator.</p>

    <!-- Status sesi (mis. password berhasil diubah) -->
    <x-auth-session-status class="mt-4" :status="session('status')" />

    @if ($errors->any())
        <div class="kj-alert" role="alert">
            {{ __('Email atau password salah.') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="kj-form" id="kj-login-form">
        @csrf

        <!-- Email -->
        <div class="kj-field">
            <label for="email">Email</label>
            <input id="email" class="kj-input" type="email" name="email" value="{{ old('email') }}"
                   placeholder="nama@sekolah.com" required autofocus autocomplete="username"
                   @if ($errors->has('email')) aria-invalid="true" @endif>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="kj-field">
            <label for="password">Password</label>
            <div class="kj-input-wrap">
                <input id="password" class="kj-input has-toggle" type="password" name="password"
                       placeholder="Masukkan password" required autocomplete="current-password"
                       @if ($errors->has('password')) aria-invalid="true" @endif>
                <button type="button" class="kj-toggle" id="kj-toggle" aria-controls="password" aria-pressed="false">Tampilkan</button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Ingat saya + lupa password -->
        <div class="kj-row">
            <label for="remember_me" class="kj-check">
                <input id="remember_me" type="checkbox" name="remember">
                Ingat saya
            </label>

            @if (Route::has('password.request'))
                <a class="kj-link" href="{{ route('password.request') }}">Lupa password?</a>
            @endif
        </div>

        <button type="submit" class="kj-submit" id="kj-submit">
            <span>Masuk</span>
            <svg width="32" height="18" viewBox="0 0 32 18" aria-hidden="true">
                <circle class="kj-dot-l" cx="10" cy="9" r="8" fill="none" stroke="#fff" stroke-width="1.6"/>
                <circle class="kj-dot-r" cx="22" cy="9" r="8" fill="#FFB020" fill-opacity=".9"/>
            </svg>
        </button>
    </form>

    <p class="kj-foot">
        Akun hanya dibuat oleh administrator. Hubungi BKK jika belum memiliki akun.
    </p>

    <script>
        (function () {
            var pwd = document.getElementById('password');
            var toggle = document.getElementById('kj-toggle');
            var form = document.getElementById('kj-login-form');
            var submit = document.getElementById('kj-submit');

            toggle.addEventListener('click', function () {
                var show = pwd.type === 'password';
                pwd.type = show ? 'text' : 'password';
                toggle.textContent = show ? 'Sembunyikan' : 'Tampilkan';
                toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
            });

            // Cegah klik ganda saat form dikirim
            form.addEventListener('submit', function () {
                submit.disabled = true;
            });
        })();
    </script>
</x-guest-layout>