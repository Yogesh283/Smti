<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.lang-boot')
    <title>एडमिन डैशबोर्ड</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/samaj.css') }}">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-side">
            <h1><span class="lang-hi">एडमिन डैशबोर्ड</span><span class="lang-en">Admin dashboard</span></h1>
            <p class="fine"><span class="lang-hi">नमूना आँकड़े, अभी लाइव डेटा नहीं।</span><span class="lang-en">Sample figures. This is not live data.</span></p>
            <nav>
                <button class="admin-link is-selected" type="button" data-admin-tab="overview"><span class="lang-hi">डैशबोर्ड</span><span class="lang-en">Dashboard</span></button>
                <button class="admin-link" type="button" data-admin-tab="members"><span class="lang-hi">सदस्य सूची</span><span class="lang-en">Member list</span></button>
                <button class="admin-link" type="button" data-admin-tab="donations"><span class="lang-hi">दान रिपोर्ट</span><span class="lang-en">Donation report</span></button>
                <button class="admin-link" type="button" data-admin-tab="projects"><span class="lang-hi">प्रोजेक्ट</span><span class="lang-en">Projects</span></button>
                <a class="admin-link" href="{{ url('/') }}"><span class="lang-hi">वेबसाइट पर जाएँ</span><span class="lang-en">Go to the website</span></a>
            </nav>
        </aside>
        <div class="admin-main">
            @yield('content')
        </div>
    </div>
    <script src="{{ asset('js/samaj.js') }}" defer></script>
</body>
</html>
