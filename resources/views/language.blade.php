<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Bahasa | CargoTrace</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #EFF5E8;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 15px;
            color: #385638;
        }

        .container {
            width: 100%;
            max-width: 760px;
            background: #FFFFFF;
            border-radius: 22px;
            padding: 40px;
            box-shadow: 0 12px 40px rgba(56, 86, 56, .10);
        }

        .logo {
            text-align: center;
            margin-bottom: 32px;
        }

        .logo-icon {
            width: 65px;
            height: 65px;
            border-radius: 18px;
            background: #A8C58A;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 30px;
        }

        .logo h1 {
            font-size: 29px;
            letter-spacing: 3px;
            color: #385638;
        }

        .logo p {
            color: #84947B;
            font-size: 12px;
            margin-top: 8px;
            letter-spacing: 1px;
        }

        .heading {
            text-align: center;
            margin-bottom: 25px;
        }

        .heading h2 {
            font-size: 23px;
            margin-bottom: 10px;
        }

        .heading p {
            color: #84947B;
            font-size: 14px;
            line-height: 1.6;
        }

        .search-box {
            margin-bottom: 18px;
        }

        .search-box input {
            width: 100%;
            padding: 15px 17px;
            border: 1px solid #DCE8D3;
            border-radius: 11px;
            outline: none;
            font-size: 14px;
            color: #385638;
        }

        .search-box input:focus {
            border-color: #A8C58A;
            box-shadow: 0 0 0 3px rgba(168, 197, 138, .15);
        }

        .language-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            max-height: 350px;
            overflow-y: auto;
            padding: 3px;
        }

        .language-option {
            border: 1px solid #DCE8D3;
            border-radius: 11px;
            padding: 16px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: .2s;
            color: #385638;
        }

        .language-option:hover {
            background: #F2F7ED;
            border-color: #A8C58A;
        }

        .language-option:has(input:checked) {
            background: #EFF5E8;
            border: 2px solid #A8C58A;
        }

        .language-option input {
            accent-color: #71965D;
            width: 17px;
            height: 17px;
        }

        .language-name {
            font-size: 14px;
            font-weight: 600;
        }

        .language-native {
            font-size: 12px;
            color: #84947B;
            margin-top: 4px;
        }

        .continue-btn {
            width: 100%;
            border: none;
            border-radius: 11px;
            padding: 16px;
            margin-top: 24px;
            background: #A8C58A;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .continue-btn:hover {
            background: #8EAF70;
        }

        .footer {
            text-align: center;
            color: #84947B;
            font-size: 11px;
            margin-top: 24px;
        }

        @media (max-width: 550px) {
            .container {
                padding: 27px 20px;
            }

            .language-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/cargotrace-theme.css') }}?v={{ filemtime(public_path('css/cargotrace-theme.css')) }}">
</head>

<body>

<div class="container">

    <div class="logo">
        <div class="logo-icon">C</div>
        <h1>CARGOTRACE</h1>
        <p>GLOBAL SHIPMENT VISIBILITY & TRACKING</p>
    </div>

    <div class="heading">
        <h2>Pilih Bahasa Anda</h2>
        <p>
            Pilih bahasa yang ingin digunakan
            untuk mengakses seluruh fitur CargoTrace.
        </p>
    </div>

    <form action="{{ route('language.save') }}" method="POST">
        @csrf

        <div class="search-box">
            <input
                type="text"
                id="searchLanguage"
                placeholder="Cari bahasa..."
                autocomplete="off"
            >
        </div>

        @php
            $languages = [
                ['id', 'Bahasa Indonesia', 'Bahasa Indonesia'],
                ['en', 'English', 'English'],
                ['ja', '日本語', 'Japanese'],
                ['ar', 'العربية', 'Arabic'],
                ['ms', 'Bahasa Melayu', 'Malay'],
                ['zh', '中文', 'Chinese'],
                ['ko', '한국어', 'Korean'],
                ['fr', 'Français', 'French'],
                ['de', 'Deutsch', 'German'],
                ['es', 'Español', 'Spanish'],
                ['pt', 'Português', 'Portuguese'],
                ['ru', 'Русский', 'Russian'],
                ['it', 'Italiano', 'Italian'],
                ['nl', 'Nederlands', 'Dutch'],
                ['tr', 'Türkçe', 'Turkish'],
                ['hi', 'हिन्दी', 'Hindi'],
                ['bn', 'বাংলা', 'Bengali'],
                ['ur', 'اردو', 'Urdu'],
                ['th', 'ไทย', 'Thai'],
                ['vi', 'Tiếng Việt', 'Vietnamese'],
                ['fil', 'Filipino', 'Filipino'],
                ['pl', 'Polski', 'Polish'],
                ['el', 'Ελληνικά', 'Greek'],
                ['sv', 'Svenska', 'Swedish'],
                ['da', 'Dansk', 'Danish'],
                ['no', 'Norsk', 'Norwegian'],
                ['fi', 'Suomi', 'Finnish'],
                ['uk', 'Українська', 'Ukrainian'],
                ['cs', 'Čeština', 'Czech'],
                ['hu', 'Magyar', 'Hungarian'],
                ['ro', 'Română', 'Romanian'],
                ['bg', 'Български', 'Bulgarian'],
                ['hr', 'Hrvatski', 'Croatian'],
                ['sr', 'Српски', 'Serbian'],
                ['sk', 'Slovenčina', 'Slovak'],
                ['he', 'עברית', 'Hebrew'],
                ['fa', 'فارسی', 'Persian'],
                ['sw', 'Kiswahili', 'Swahili'],
                ['am', 'አማርኛ', 'Amharic'],
                ['ha', 'Hausa', 'Hausa'],
                ['yo', 'Yorùbá', 'Yoruba'],
                ['zu', 'isiZulu', 'Zulu'],
                ['af', 'Afrikaans', 'Afrikaans'],
                ['ta', 'தமிழ்', 'Tamil'],
                ['te', 'తెలుగు', 'Telugu'],
                ['mr', 'मराठी', 'Marathi'],
                ['gu', 'ગુજરાતી', 'Gujarati'],
                ['pa', 'ਪੰਜਾਬੀ', 'Punjabi'],
                ['ne', 'नेपाली', 'Nepali'],
                ['si', 'සිංහල', 'Sinhala'],
                ['km', 'ភាសាខ្មែរ', 'Khmer'],
                ['lo', 'ລາວ', 'Lao'],
                ['my', 'မြန်မာဘာသာ', 'Burmese'],
                ['mn', 'Монгол', 'Mongolian'],
                ['uz', 'Oʻzbek', 'Uzbek'],
                ['kk', 'Қазақша', 'Kazakh'],
                ['az', 'Azərbaycan dili', 'Azerbaijani'],
                ['ka', 'ქართული', 'Georgian'],
                ['hy', 'Հայերեն', 'Armenian'],
                ['sq', 'Shqip', 'Albanian'],
                ['is', 'Íslenska', 'Icelandic'],
                ['et', 'Eesti', 'Estonian'],
                ['lv', 'Latviešu', 'Latvian'],
                ['lt', 'Lietuvių', 'Lithuanian'],
                ['jv', 'Basa Jawa', 'Javanese'],
                ['su', 'Basa Sunda', 'Sundanese'],
                ['ca', 'Català', 'Catalan'],
                ['eu', 'Euskara', 'Basque'],
                ['gl', 'Galego', 'Galician'],
            ];
        @endphp

        <div class="language-list" id="languageList">

            @foreach ($languages as $language)
                <label class="language-option"
                       data-search="{{ strtolower($language[1].' '.$language[2]) }}">

                    <input
                        type="radio"
                        name="language"
                        value="{{ $language[0] }}"
                        {{ $language[0] === 'id' ? 'checked' : '' }}
                        required
                    >

                    <div>
                        <div class="language-name">
                            {{ $language[1] }}
                        </div>

                        <div class="language-native">
                            {{ $language[2] }}
                        </div>
                    </div>

                </label>
            @endforeach

        </div>

        <button type="submit" class="continue-btn">
            Lanjutkan
        </button>

    </form>

    <div class="footer">
        © {{ date('Y') }} CargoTrace. All Rights Reserved.
    </div>

</div>

<script>
    const searchInput = document.getElementById('searchLanguage');
    const languageOptions = document.querySelectorAll('.language-option');

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();

        languageOptions.forEach(option => {
            const searchText = option.dataset.search;

            option.style.display = searchText.includes(keyword)
                ? 'flex'
                : 'none';
        });
    });
</script>

</body>
</html>
