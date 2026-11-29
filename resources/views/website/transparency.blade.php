@extends('layouts.website')

@section('title', 'पारदर्शिता')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">पूर्ण पारदर्शिता</span><span class="lang-en">Full transparency</span></h1>
        <p class="muted"><span class="lang-hi">सहयोग का हिसाब स्क्रीन पर साफ दिखे – यही इस पेज का वादा है।</span><span class="lang-en">The account of support should be clear on the screen. That is this page’s promise.</span></p>
    </div>
    <div class="trust-grid">
        <article class="trust"><h2><span class="lang-hi">रसीद नंबर</span><span class="lang-en">Receipt number</span></h2><p><span class="lang-hi">दान या सदस्यता के बाद रसीद पर नंबर, राशि, प्रोजेक्ट और तारीख दिखती है।</span><span class="lang-en">After a donation or membership, the receipt shows a number, the amount, the project and the date.</span></p></article>
        <article class="trust"><h2><span class="lang-hi">प्रोजेक्ट का नाम</span><span class="lang-en">Project name</span></h2><p><span class="lang-hi">राशि किसी एक प्रोजेक्ट के साथ जुड़कर दिखती है, खाली नहीं रहती।</span><span class="lang-en">The amount is shown against one project. It is not left blank.</span></p></article>
        <article class="trust"><h2><span class="lang-hi">प्रिंट / PDF</span><span class="lang-en">Print / PDF</span></h2><p><span class="lang-hi">रसीद वाले बटन से ब्राउज़र की प्रिंट विंडो खुलती है। वहाँ PDF चुनी जा सकती है।</span><span class="lang-en">The receipt button opens the browser’s print window. A PDF can be chosen there.</span></p></article>
        <article class="trust"><h2><span class="lang-hi">नमूना आँकड़े</span><span class="lang-en">Sample figures</span></h2><p><span class="lang-hi">कुल राशि, सदस्य और मासिक पट्टी अभी नमूना आँकड़ों से बनी है। असली हिसाब प्रोजेक्ट चालू होने के बाद दिखेगा।</span><span class="lang-en">The total, the members and the monthly bars are still made from sample figures. The real account will show after a project is live.</span></p></article>
    </div>
@endsection
