<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | CargoTrace</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --ct-navy:#06152d;
            --ct-navy-2:#0b2345;
            --ct-blue:#a78bfa;
            --ct-blue-2:#6d28d9;
            --ct-text:#f5f9ff;
            --ct-muted:#a9bdd6;
        }
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Inter',sans-serif; }
        body {
            min-height:100vh; display:flex; align-items:center; justify-content:center;
            padding:34px 20px; color:var(--ct-text); overflow-x:hidden; position:relative;
            background:
                radial-gradient(ellipse at 12% 50%,rgba(124,58,237,.30),transparent 34%),
                radial-gradient(ellipse at 90% 24%,rgba(139,92,246,.20),transparent 32%),
                linear-gradient(120deg,#020b1b 0%,#061a38 48%,#031127 100%);
        }
        body::before {
            content:""; position:fixed; inset:0; pointer-events:none; opacity:.32;
            background-image:radial-gradient(circle,rgba(167,139,250,.75) 1px,transparent 1.7px);
            background-size:19px 19px;
            mask-image:linear-gradient(90deg,transparent 0%,#000 72%,#000 100%);
        }
        body::after {
            content:""; position:fixed; left:-8%; right:-8%; bottom:-26%; height:47%;
            pointer-events:none; opacity:.9;
            background:linear-gradient(165deg,transparent 20%,rgba(91,33,182,.18) 50%,rgba(139,92,246,.30) 100%);
            border-top:2px solid rgba(167,139,250,.55); transform:skewY(-5deg);
        }
        .login-scene {
            position:fixed; inset:0; z-index:0; pointer-events:none; overflow:hidden;
            background-image:url('/images/cargotrace-login-scene.svg');
            background-position:center; background-size:cover; opacity:.82;
        }
        .login-container {
            width:min(100%,690px); padding:42px 66px 38px; border-radius:30px;
            background:linear-gradient(145deg,rgba(13,43,80,.94),rgba(5,22,48,.96));
            border:1px solid rgba(167,139,250,.82);
            box-shadow:0 28px 90px rgba(0,0,0,.55),0 0 42px rgba(124,58,237,.20),inset 0 1px 0 rgba(255,255,255,.12);
            position:relative; z-index:2; backdrop-filter:blur(18px);
            animation:appear .55s ease both;
        }
        .login-container::before {
            content:""; position:absolute; inset:0; border-radius:inherit; pointer-events:none;
            background:linear-gradient(120deg,rgba(167,139,250,.12),transparent 35%,transparent 70%,rgba(91,33,182,.10));
        }
        @keyframes appear { from{opacity:0;transform:translateY(18px)} to{opacity:1;transform:translateY(0)} }
        .logo { text-align:center; margin-bottom:30px; position:relative; }
        .login-visual { position:relative; width:100px; height:82px; margin:0 auto 9px; display:flex; align-items:center; justify-content:center; }
        .logo-icon {
            width:67px;height:67px;border-radius:19px;display:flex;align-items:center;justify-content:center;
            color:#fff;font-size:30px;background:linear-gradient(135deg,#a78bfa,#6d28d9);
            box-shadow:0 9px 30px rgba(139,92,246,.45),inset 0 1px 0 rgba(255,255,255,.5);
            animation:logoFloat 4s ease-in-out infinite;
        }
        .logo-icon::after { content:"";position:absolute;width:84px;height:84px;border:1px solid rgba(167,139,250,.42);border-radius:25px;transform:rotate(25deg); }
        .orbit-icon { position:absolute;width:25px;height:25px;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;background:#30205f;border:1px solid rgba(167,139,250,.45);font-size:10px;box-shadow:0 5px 15px rgba(0,0,0,.25); }
        .orbit-icon.one{top:0;left:0}.orbit-icon.two{top:0;right:0;background:#6d28d9}.orbit-icon.three{bottom:0;left:5px;background:#5b21b6}.orbit-icon.four{bottom:0;right:5px;background:#45258a}
        @keyframes logoFloat{0%,100%{transform:translateY(0)}50%{transform:translateY(-5px)}}
        .logo h1 {font-size:35px;letter-spacing:-1.5px;font-weight:800;color:#fff;text-transform:none}
        .logo h1 span {color:#c4b5fd}
        .logo p {font-size:11px;color:#b7cbe2;margin-top:8px;letter-spacing:.8px;font-weight:500}
        .heading {text-align:center;margin-bottom:29px}
        .heading h2 {font-size:27px;font-weight:800;color:#fff;margin-bottom:8px;letter-spacing:-.7px}
        .heading p {color:#a9bdd6;font-size:14px;line-height:1.65}
        .form-group {margin-bottom:20px;position:relative}
        .form-group label {display:block;font-size:13px;font-weight:700;color:#f2f7ff;margin-bottom:9px}
        .input-wrapper {position:relative}
        .input-wrapper>i {position:absolute;left:17px;top:50%;transform:translateY(-50%);color:#c4b5fd;font-size:14px}
        .form-group input {
            width:100%;padding:15px 46px;border:1px solid rgba(161,190,222,.48);border-radius:13px;
            outline:none;background:rgba(17,43,76,.82);color:#fff;font-size:14px;transition:.2s;
        }
        .form-group input::placeholder{color:#91a8c3}
        .form-group input:focus{border-color:#c4b5fd;background:rgba(12,42,79,.98);box-shadow:0 0 0 4px rgba(139,92,246,.18)}
        .toggle-password{position:absolute;right:14px;top:50%;transform:translateY(-50%);border:0;background:transparent;color:#a9bdd6;cursor:pointer;padding:6px}
        .toggle-password:hover{color:#ddd6fe}
        .remember{display:flex;align-items:center;gap:9px;font-size:12px;color:#b7cbe2;margin:5px 0 23px;cursor:pointer}
        .remember input{width:15px;height:15px;accent-color:#8b5cf6;cursor:pointer}
        .login-btn {
            width:100%;padding:16px;border:0;border-radius:13px;
            background:linear-gradient(105deg,#a78bfa 0%,#7c3aed 54%,#4c1d95 100%);
            color:#fff;font-size:15px;font-weight:800;cursor:pointer;transition:.25s;
            box-shadow:0 10px 25px rgba(109,40,217,.30);
        }
        .login-btn:hover{transform:translateY(-2px);box-shadow:0 14px 30px rgba(109,40,217,.42);filter:brightness(1.08)}
        .login-btn:active{transform:translateY(0)}
        .error{color:#ffaaa6;font-size:12px;margin-top:7px}
        .error-box{background:rgba(127,29,29,.25);border:1px solid rgba(248,113,113,.45);border-radius:10px;padding:12px;margin-bottom:19px;font-size:12px;color:#fecaca}
        .back-link{display:block;text-align:center;margin:20px auto 0;font-size:12px;color:#a9c6e4;text-decoration:none;transition:.2s}
        .back-link:hover{color:#c4b5fd}
        .footer{text-align:center;font-size:10px;color:#7792b1;margin-top:23px;padding-top:17px;border-top:1px solid rgba(148,185,222,.17)}
        .security-note{text-align:center;font-size:10px;color:#8ca8c7;margin-top:13px}
        .security-note i{color:#a78bfa;margin-right:4px}
        #loginLanguageModal>div{background:#0b2345!important;border:1px solid rgba(167,139,250,.45);color:#fff}
        #loginLanguageModal>div>div:first-child{background:#06152d!important}
        #loginLanguageModal label{color:#eaf4ff!important}
        #loginLanguageSelect{background:#211b48!important;color:#fff!important;border-color:#62528d!important}
        @media(max-width:600px){
            body{padding:16px}.login-container{padding:32px 24px;border-radius:22px}
            .logo h1{font-size:29px}.heading h2{font-size:23px}
        }
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important}}
    </style>
</head>

<body>

<div class="login-scene" aria-hidden="true"></div>
<div class="login-container">

    <div class="logo">
        <div class="login-visual" aria-hidden="true">
            <span class="orbit-icon one"><i class="fa-solid fa-box"></i></span>
            <span class="orbit-icon two"><i class="fa-solid fa-plane"></i></span>
            <span class="orbit-icon three"><i class="fa-solid fa-truck-fast"></i></span>
            <span class="orbit-icon four"><i class="fa-solid fa-location-dot"></i></span>
            <div class="logo-icon"><i class="fa-solid fa-box"></i></div>
        </div>
        <h1>Cargo<span>Trace</span></h1>
        <p>GLOBAL SHIPMENT VISIBILITY & TRACKING</p>
    </div>

    <div class="heading">
        <h2>Masuk ke CargoTrace</h2>
        <p>Platform Pelacakan &amp; Manajemen Logistik Global</p>
    </div>

    @if ($errors->any())
        <div class="error-box">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">{{ __('Email') }}</label>

            <div class="input-wrapper">
                <i class="fa-solid fa-envelope"></i>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email Anda"
                    autocomplete="email"
                    required
                >
            </div>

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">{{ __('Password') }}</label>

            <div class="input-wrapper">
                <i class="fa-solid fa-lock"></i>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password Anda"
                    autocomplete="current-password"
                    required
                >

                <button
                    type="button"
                    class="toggle-password"
                    id="togglePassword"
                    aria-label="Tampilkan kata sandi"
                >
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>

            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <label class="remember">
            <input type="checkbox" name="remember" value="1">
            {{ __('Remember Me') }}
        </label>

        <button type="submit" class="login-btn">
            <i class="fa-solid fa-right-to-bracket"></i>
            Masuk
        </button>
    </form>

    <button type="button" id="loginLanguageOpenBtn" class="back-link" style="background:none;border:0;cursor:pointer;">
    <i class="fa-solid fa-globe"></i>
    &nbsp;← {{ __('Select Language') }}
</button>

<div id="loginLanguageModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(5,15,32,.75);align-items:center;justify-content:center;padding:20px;">
    <div style="width:100%;max-width:420px;background:white;border-radius:18px;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,.3);">
        <div style="background:#111827;color:white;padding:22px 24px;display:flex;justify-content:space-between;align-items:center;">
            <div>
                <h3 style="font-size:19px;font-weight:800;">{{ __('Language Settings') }}</h3>
                <p style="font-size:12px;color:#CBD5E1;margin-top:5px;">Choose your preferred language for the entire CargoTrace website</p>
            </div>
            <button type="button" id="loginLanguageCloseBtn" style="font-size:25px;color:white;background:none;border:0;cursor:pointer;">&times;</button>
        </div>

        <form action="{{ route('language.save') }}" method="POST" style="padding:25px;">
            @csrf
            <label for="loginLanguageSelect" style="display:block;font-size:13px;font-weight:700;margin-bottom:10px;color:#142642;">{{ __('Choose Language') }}</label>

            <select name="language" id="loginLanguageSelect" required style="width:100%;padding:13px;border:1px solid #CBD5E1;border-radius:10px;color:#142642;background:white;">
                @php
                    $languageOptions = [
                        'id'=>'🇮🇩 Bahasa Indonesia','en'=>'🇬🇧 English','es'=>'🇪🇸 Español','fr'=>'🇫🇷 Français',
                        'de'=>'🇩🇪 Deutsch','it'=>'🇮🇹 Italiano','pt'=>'🇵🇹 Português','nl'=>'🇳🇱 Nederlands',
                        'ru'=>'🇷🇺 Русский','ar'=>'🇸🇦 العربية','zh-CN'=>'🇨🇳 中文（简体）','ja'=>'🇯🇵 日本語',
                        'ko'=>'🇰🇷 한국어','hi'=>'🇮🇳 हिन्दी','bn'=>'বাংলা','ur'=>'اردو','tr'=>'Türkçe',
                        'th'=>'ไทย','vi'=>'Tiếng Việt','ms'=>'Bahasa Melayu','tl'=>'Filipino','sv'=>'Svenska',
                        'da'=>'Dansk','no'=>'Norsk','fi'=>'Suomi','pl'=>'Polski','uk'=>'Українська',
                        'el'=>'Ελληνικά','he'=>'עברית','fa'=>'فارسی','sw'=>'Kiswahili',
                        'ta'=>'தமிழ்','te'=>'తెలుగు','mr'=>'मराठी','gu'=>'ગુજરાતી','pa'=>'ਪੰਜਾਬੀ','ne'=>'नेपाली',
                        'si'=>'සිංහල','km'=>'ភាសាខ្មែរ','lo'=>'ລາວ','my'=>'မြန်မာ','am'=>'አማርኛ',
                        'ha'=>'Hausa','yo'=>'Yorùbá','zu'=>'isiZulu','af'=>'Afrikaans','ro'=>'Română',
                        'hu'=>'Magyar','cs'=>'Čeština','sk'=>'Slovenčina','bg'=>'Български','hr'=>'Hrvatski',
                        'sr'=>'Српски','sl'=>'Slovenščina','et'=>'Eesti','lv'=>'Latviešu','lt'=>'Lietuvių','is'=>'Íslenska'
                    ];
                @endphp
                @foreach($languageOptions as $code => $label)
                    <option value="{{ $code }}" @selected(session('translation_language', 'id') === $code)>{{ $label }}</option>
                @endforeach
            </select>

            <button type="submit" style="width:100%;margin-top:20px;padding:13px;background:linear-gradient(105deg,#a78bfa,#6d28d9);color:white;border:0;border-radius:10px;font-weight:700;cursor:pointer;">
                <i class="fa-solid fa-check"></i> {{ __('Save Language') }}
            </button>
        </form>
    </div>
</div>

    <div class="security-note">
        <i class="fa-solid fa-shield-halved"></i>
        Secure CargoTrace Authentication
    </div>

    <div class="footer">
        © {{ date('Y') }} CargoTrace. All Rights Reserved.
    </div>

</div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';

        this.innerHTML = isPassword
            ? '<i class="fa-solid fa-eye-slash"></i>'
            : '<i class="fa-solid fa-eye"></i>';

        this.setAttribute(
            'aria-label',
            isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
        );
    });

    const loginLanguageModal = document.getElementById('loginLanguageModal');
    const loginLanguageOpenBtn = document.getElementById('loginLanguageOpenBtn');
    const loginLanguageCloseBtn = document.getElementById('loginLanguageCloseBtn');

    if (loginLanguageModal && loginLanguageOpenBtn && loginLanguageCloseBtn) {
        loginLanguageOpenBtn.addEventListener('click', function () {
            loginLanguageModal.style.display = 'flex';
        });

        loginLanguageCloseBtn.addEventListener('click', function () {
            loginLanguageModal.style.display = 'none';
        });

        loginLanguageModal.addEventListener('click', function (event) {
            if (event.target === loginLanguageModal) {
                loginLanguageModal.style.display = 'none';
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                loginLanguageModal.style.display = 'none';
            }
        });
    }</script>

</body>
</html>
