@extends('layouts.website')

@section('title', 'हमारे बारे में')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">हमारे बारे में</span><span class="lang-en">About us</span></h1>
        <p class="muted"><span class="lang-hi">श्रीराम फुलमाली समाज कल्याण समिति शिक्षा, एकता, सेवा, स्वाभिमान और समृद्ध समाज के लिए एक साझा मंच है।</span><span class="lang-en">Shri Ram Phoolmali Samaj Kalyan Samiti is a shared platform for education, unity, service, dignity and a prosperous community.</span></p>
    </div>
    <div class="trust-grid">
        <article class="trust"><h2><span class="lang-hi">शिक्षा</span><span class="lang-en">Education</span></h2><p><span class="lang-hi">पढ़ाई बीच में न रुके, इसलिए विद्यार्थियों की मदद एक अलग प्रोजेक्ट है।</span><span class="lang-en">Studies should not stop, so help for students is a separate project.</span></p></article>
        <article class="trust"><h2><span class="lang-hi">एकता</span><span class="lang-en">Unity</span></h2><p><span class="lang-hi">₹100 की एक सदस्यता पूरे समाज को नौ कार्यों से जोड़ती है।</span><span class="lang-en">One membership of ₹100 connects the community with the nine works.</span></p></article>
        <article class="trust"><h2><span class="lang-hi">सेवा</span><span class="lang-en">Service</span></h2><p><span class="lang-hi">अन्न, धर्मशाला, विवाह, गौशाला और राहत – सेवा के अलग-अलग रास्ते।</span><span class="lang-en">Food, a dharamshala, weddings, a gaushala and relief are different paths of service.</span></p></article>
        <article class="trust"><h2><span class="lang-hi">स्वाभिमान</span><span class="lang-en">Dignity</span></h2><p><span class="lang-hi">सहयोग दया नहीं, समाज की अपनी सामूहिक जिम्मेदारी है।</span><span class="lang-en">Support is not charity. It is the community’s own shared responsibility.</span></p></article>
    </div>
    <section class="panel" style="margin-top: 16px;">
        <h2><span class="lang-hi">यह मंच अभी क्या करता है?</span><span class="lang-en">What does this platform do right now?</span></h2>
        <p><span class="lang-hi">लॉगिन, रजिस्टर, OTP जाँच, दान और सदस्यता की रसीद अब डेटाबेस में सेव होती है। अभी लोकल टेस्ट मोड है — असली पेमेंट गेटवे जुड़ने तक बैंक से रुपया नहीं कटता।</span><span class="lang-en">Login, register, OTP check, donations and membership receipts are now saved in the database. Local test mode only — no bank charge until a live payment gateway is connected.</span></p>
        <a class="btn btn-gold" href="{{ url('/membership') }}"><span class="lang-hi">सदस्यता देखें</span><span class="lang-en">See membership</span></a>
    </section>
@endsection
