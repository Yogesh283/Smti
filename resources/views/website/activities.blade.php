@extends('layouts.website')

@section('title', 'गतिविधियाँ')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">गतिविधियाँ</span><span class="lang-en">Activities</span></h1>
        <p class="muted"><span class="lang-hi">ये कार्यक्रम नमूना कार्ड हैं, ताकि पेज का स्वरूप दिखे। तारीखें बाद में असली कार्यक्रम से बदली जाएँगी।</span><span class="lang-en">These programmes are sample cards, so the page has a shape. Dates will be replaced when real programmes are fixed.</span></p>
    </div>
    <div class="news-grid">
        <article class="news-card"><p class="lead"><span class="lang-hi">युवा सम्मेलन</span><span class="lang-en">Youth conference</span></p><h2><span class="lang-hi">समाज की नई दिशा</span><span class="lang-en">A new direction for the community</span></h2><p><span class="lang-hi">शिक्षा, रोजगार और सेवा पर खुली बातचीत का कार्यक्रम।</span><span class="lang-en">An open conversation on education, work and service.</span></p><a class="btn btn-line" href="{{ url('/donate') }}?project=yuva"><span class="lang-hi">सहयोग करें</span><span class="lang-en">Contribute</span></a></article>
        <article class="news-card"><p class="lead"><span class="lang-hi">अन्न सेवा</span><span class="lang-en">Food service</span></p><h2><span class="lang-hi">दैनिक भंडार</span><span class="lang-en">Daily kitchen</span></h2><p><span class="lang-hi">जरूरतमंद लोगों तक भोजन पहुँचाने की नियमित सेवा।</span><span class="lang-en">A regular service that takes food to people in need.</span></p><a class="btn btn-line" href="{{ url('/donate') }}?project=ann"><span class="lang-hi">सहयोग करें</span><span class="lang-en">Contribute</span></a></article>
        <article class="news-card"><p class="lead"><span class="lang-hi">स्वास्थ्य</span><span class="lang-en">Health</span></p><h2><span class="lang-hi">राहत शिविर</span><span class="lang-en">Relief camp</span></h2><p><span class="lang-hi">जाँच, सलाह और आपदा के समय मदद का शिविर।</span><span class="lang-en">A camp for check-ups, advice and help during a disaster.</span></p><a class="btn btn-line" href="{{ url('/donate') }}?project=kalyan"><span class="lang-hi">सहयोग करें</span><span class="lang-en">Contribute</span></a></article>
        <article class="news-card"><p class="lead"><span class="lang-hi">विवाह</span><span class="lang-en">Wedding</span></p><h2><span class="lang-hi">सामूहिक विवाह</span><span class="lang-en">Community wedding</span></h2><p><span class="lang-hi">जरूरतमंद परिवारों की बेटियों के विवाह में समाज का साथ।</span><span class="lang-en">The community stands with the weddings of daughters from families in need.</span></p><a class="btn btn-line" href="{{ url('/donate') }}?project=vivah"><span class="lang-hi">सहयोग करें</span><span class="lang-en">Contribute</span></a></article>
    </div>
@endsection
