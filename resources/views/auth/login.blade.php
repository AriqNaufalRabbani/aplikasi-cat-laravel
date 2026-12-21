<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <title>Login — Aplikasi CAT Perumda Tirta Benteng Kota Tangerang</title>
    <link rel="icon" href="{{ asset('images/logo.jpg') }}" type="image/jpeg">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,700&family=Mulish:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/login/style.css') }}">
    <style>
        .alert.show { display: flex !important; }
        .btn-submit {
            width: 100%;
            padding: 13px 20px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: #fff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.3);
            transition: all .2s ease;
            margin-top: 8px;
        }
        .btn-submit:hover { filter: brightness(1.07); transform: translateY(-1px); }
        .toggle-pass {
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
            background: none; border: none; color: #94a3b8; cursor: pointer; padding: 4px;
        }
    </style>
</head>
<body class="login-page">
    <div class="left">
        <div class="waves">
            <div class="w w1"></div>
            <div class="w w2"></div>
            <div class="w w3"></div>
        </div>

        <div class="brand">
            <div class="brand-ico">
                <img src="{{ asset('images/logo.jpg') }}" width="26" height="26" alt="Logo PDAM" style="border-radius:6px;object-fit:cover;">
            </div>
            <div class="brand-txt">
                <div class="name">CAT UJIAN SELEKSI PDAM</div>
                <div class="sub">KOTA TANGERANG TIRTA BENTENG</div>
            </div>
        </div>

        <div class="badge">
            <div class="badge-dot"></div>
            <span>Transparan · Akuntabel · Berbasis Digital</span>
        </div>

        <div class="hero">
            <h1>Aplikasi <em>CAT</em> PDAM<br /> Kota Tangerang</h1>
            <p>
                Sistem aplikasi Computer Assisted Test (CAT) resmi Perumda Tirta Benteng
                Kota Tangerang untuk pelaksanaan ujian seleksi dan evaluasi pegawai yang
                terstandardisasi, transparan, dan real-time.
            </p>
        </div>

        <div class="features">
            <div class="feat">
                <div class="feat-ico"><i class="fa-solid fa-check" style="font-size:11px;color:#fff;"></i></div>
                Sistem Ujian CAT terstandarisasi untuk transparansi
            </div>
            <div class="feat">
                <div class="feat-ico"><i class="fa-solid fa-chart-line" style="font-size:11px;color:#fff;"></i></div>
                Skor otomatis &amp; pengumuman hasil real-time
            </div>
            <div class="feat">
                <div class="feat-ico"><i class="fa-solid fa-certificate" style="font-size:11px;color:#fff;"></i></div>
                Sertifikat &amp; riwayat hasil seleksi tersimpan aman di PostgreSQL
            </div>
        </div>

        <div class="footer-icons">
            <div class="icon-item"><i class="fa-solid fa-user-tie"></i> REKRUTMEN</div>
            <div class="icon-item"><i class="fa-solid fa-laptop-code"></i> UJIAN</div>
            <div class="icon-item"><i class="fa-solid fa-chart-line"></i> HASIL</div>
        </div>
    </div>

    <div class="right">
        <div class="form-box">
            <form action="{{ route('login.process') }}" method="POST" autocomplete="off">
                @csrf
                <div class="tagline">Selamat Datang</div>
                <h1 class="form-title">Masuk ke<br />Portal Aplikasi CAT</h1>
                <p class="form-desc">
                    Silakan masukkan username atau email serta kata sandi Anda untuk mengakses portal.
                </p>

                @if($errors->any())
                    <div class="alert show">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert show" style="background:#dcfce7;border-color:#86efac;color:#15803d;">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <div class="field">
                    <label for="username">Username / Email</label>
                    <div class="inp-wrap">
                        <span class="inp-ico"><i class="fa-regular fa-user"></i></span>
                        <input type="text" id="username" name="username" value="{{ old('username') }}"
                               placeholder="Masukkan username atau email" autocomplete="username" required autofocus />
                    </div>
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <div class="inp-wrap" style="position:relative;">
                        <span class="inp-ico"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" id="password" name="password" placeholder="Masukkan kata sandi"
                               autocomplete="current-password" required style="padding-right:44px;" />
                        <button type="button" class="toggle-pass" onclick="togglePass()" title="Lihat kata sandi">
                            <i class="fa-regular fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <span>Masuk Portal</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        function togglePass() {
            const inp = document.getElementById('password');
            const ico = document.getElementById('eyeIcon');
            if (inp.type === 'password') {
                inp.type = 'text';
                ico.className = 'fa-regular fa-eye-slash';
            } else {
                inp.type = 'password';
                ico.className = 'fa-regular fa-eye';
            }
        }
    </script>
</body>
</html>
