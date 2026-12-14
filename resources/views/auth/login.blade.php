<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0F294A">
    <title>Masuk | SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        :root {
            --siakad-navy: #0F294A;
            --siakad-background: #F4F6F9;
        }

        body {
            min-height: 100vh;
            background: var(--siakad-background);
            color: #233247;
        }

        .login-shell {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 2rem 1rem;
        }

        .login-card {
            width: min(100%, 960px);
            overflow: hidden;
            border: 0;
            border-radius: 1.25rem;
            box-shadow: 0 1.5rem 4rem rgba(15, 41, 74, 0.14);
        }

        .brand-panel {
            position: relative;
            display: flex;
            min-height: 540px;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: 3rem;
            background:
                radial-gradient(circle at 90% 15%, rgba(255, 255, 255, 0.13), transparent 30%),
                linear-gradient(145deg, #163b68, var(--siakad-navy) 68%);
            color: #fff;
        }

        .brand-panel::after {
            position: absolute;
            right: -5rem;
            bottom: -7rem;
            width: 18rem;
            height: 18rem;
            border: 1px solid rgba(255, 255, 255, 0.13);
            border-radius: 50%;
            box-shadow: 0 0 0 2rem rgba(255, 255, 255, 0.035), 0 0 0 4rem rgba(255, 255, 255, 0.025);
            content: "";
        }

        .brand-mark {
            display: inline-grid;
            width: 3rem;
            height: 3rem;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 0.85rem;
            background: rgba(255, 255, 255, 0.12);
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.08em;
        }

        .brand-copy {
            position: relative;
            z-index: 1;
            max-width: 24rem;
        }

        .brand-copy h1 {
            font-size: clamp(2rem, 4vw, 2.8rem);
            font-weight: 700;
            letter-spacing: -0.04em;
        }

        .brand-copy p,
        .brand-footer {
            color: rgba(255, 255, 255, 0.75);
        }

        .form-panel {
            display: flex;
            min-height: 540px;
            align-items: center;
            padding: 3.5rem clamp(1.5rem, 5vw, 4.5rem);
        }

        .login-form {
            width: 100%;
            max-width: 25rem;
            margin-inline: auto;
        }

        .form-control {
            min-height: 3rem;
            border-color: #dce2e9;
            border-radius: 0.65rem;
        }

        .form-control:focus {
            border-color: var(--siakad-navy);
            box-shadow: 0 0 0 0.2rem rgba(15, 41, 74, 0.12);
        }

        .btn-siakad {
            min-height: 3rem;
            border-color: var(--siakad-navy);
            border-radius: 0.65rem;
            background: var(--siakad-navy);
            color: #fff;
            font-weight: 600;
        }

        .btn-siakad:hover,
        .btn-siakad:focus {
            border-color: #173c68;
            background: #173c68;
            color: #fff;
        }

        .password-toggle {
            border-color: #dce2e9;
            border-radius: 0 0.65rem 0.65rem 0;
            color: #526174;
        }

        .password-toggle:hover {
            background: var(--siakad-background);
            color: var(--siakad-navy);
        }

        @media (max-width: 767.98px) {
            .login-shell {
                padding: 1rem;
            }

            .login-card {
                max-width: 28rem;
            }

            .brand-panel {
                min-height: auto;
                gap: 2rem;
                padding: 1.75rem;
            }

            .brand-copy h1 {
                font-size: 1.8rem;
            }

            .brand-copy p {
                margin-bottom: 0;
            }

            .brand-footer {
                display: none;
            }

            .form-panel {
                min-height: auto;
                padding: 2rem 1.5rem 2.25rem;
            }
        }
    </style>
</head>
<body>
    <main class="login-shell">
        <section class="login-card card">
            <div class="row g-0">
                <aside class="col-md-5 brand-panel">
                    <div class="brand-mark" aria-hidden="true">SA</div>
                    <div class="brand-copy">
                        <p class="mb-2 text-uppercase small fw-semibold">Portal Akademik</p>
                        <h1 class="mb-3">Selamat datang di SIAKAD</h1>
                        <p>Akses layanan akademik Anda dengan mudah melalui satu sistem terpadu.</p>
                    </div>
                    <p class="brand-footer mb-0 small">Sistem Informasi Akademik</p>
                </aside>

                <div class="col-md-7 form-panel">
                    <div class="login-form">
                        <div class="mb-4">
                            <h2 class="h3 mb-2 fw-bold">Masuk ke akun</h2>
                            <p class="mb-0 text-secondary">Gunakan username dan password akun akademik Anda.</p>
                        </div>

                        @if ($errors->has('username') || $errors->has('password'))
                            <div class="alert alert-danger" role="alert">
                                {{ $errors->first('username') ?: $errors->first('password') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.store') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="username" class="form-label fw-medium">Username</label>
                                <input
                                    type="text"
                                    class="form-control @error('username') is-invalid @enderror"
                                    id="username"
                                    name="username"
                                    value="{{ old('username') }}"
                                    autocomplete="username"
                                    required
                                    autofocus
                                >
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-medium">Password</label>
                                <div class="input-group has-validation">
                                    <input
                                        type="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        id="password"
                                        name="password"
                                        autocomplete="current-password"
                                        required
                                    >
                                    <button
                                        class="btn password-toggle"
                                        type="button"
                                        id="toggle-password"
                                        aria-label="Tampilkan password"
                                        aria-controls="password"
                                        aria-pressed="false"
                                    >Tampilkan</button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-siakad w-100">Masuk</button>
                        </form>

                        <p class="mt-4 mb-0 text-center small text-secondary">
                            Jika mengalami kendala, silakan hubungi bagian akademik.
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('toggle-password');

        passwordToggle.addEventListener('click', () => {
            const isVisible = passwordInput.type === 'text';

            passwordInput.type = isVisible ? 'password' : 'text';
            passwordToggle.textContent = isVisible ? 'Tampilkan' : 'Sembunyikan';
            passwordToggle.setAttribute('aria-label', isVisible ? 'Tampilkan password' : 'Sembunyikan password');
            passwordToggle.setAttribute('aria-pressed', String(!isVisible));
        });
    </script>
</body>
</html>
