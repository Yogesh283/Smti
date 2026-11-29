@extends('layouts.website')

@section('title', 'समाचार')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">समाचार</span><span class="lang-en">News</span></h1>
        <p class="muted"><span class="lang-hi">असली खबरें बाद में जुड़ेंगी। अभी पेज का स्वरूप और तीन नमूना समाचार दिख रहे हैं।</span><span class="lang-en">Real news will be added later. For now the page shows its layout and three sample items.</span></p>
    </div>
    <div class="stack">
        <article class="news-card"><p class="lead"><span class="lang-hi">सदस्यता</span><span class="lang-en">Membership</span></p><h2><span class="lang-hi">₹100 में सदस्यता अभियान शुरू</span><span class="lang-en">Membership drive proposed at ₹100</span></h2><p><span class="lang-hi">एक बार की राशि से सदस्य सभी 9 प्रोजेक्ट की जानकारी और सहयोग से जुड़ सकते हैं।</span><span class="lang-en">With the one-time amount, a member can follow all 9 projects and take part in the support.</span></p></article>
        <article class="news-card"><p class="lead"><span class="lang-hi">युवा</span><span class="lang-en">Youth</span></p><h2><span class="lang-hi">सामुदायिक युवा सम्मेलन की तैयारी</span><span class="lang-en">Preparing the community youth conference</span></h2><p><span class="lang-hi">शिक्षित और संगठित युवाओं को समाज के काम से जोड़ने की योजना।</span><span class="lang-en">A plan to connect educated and organised young people with the community’s work.</span></p></article>
        <article class="news-card"><p class="lead"><span class="lang-hi">सेवा</span><span class="lang-en">Service</span></p><h2><span class="lang-hi">धर्मशाला और अन्न सेवा साथ-साथ</span><span class="lang-en">Dharamshala and food service together</span></h2><p><span class="lang-hi">रुकने की जगह और भोजन, दोनों को समाज की अपनी सेवा माना गया है।</span><span class="lang-en">A place to stay and a meal are both treated as the community’s own service.</span></p></article>
    </div>
@endsection
