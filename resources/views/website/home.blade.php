@extends('layouts.website')

@section('title', 'श्रीराम फुलमाली समाज कल्याण समिति')

@section('hero')
    @include('partials.home-slider')
@endsection

@section('content')
    @include('partials.services-showcase')

    <div class="lang-hi website-home bento-grid">
    <section class="hero hero-message">
        <div class="hero-banner">
            <p class="kicker">पहली नज़र में</p>
            <h1>समाज की एकता, सम्मान, सेवा और उज्ज्वल भविष्य के लिए एक सामूहिक प्रयास</h1>
        </div>
        <div class="hero-body">
            <p>हमारा संकल्प है कि फूल माली बागवान समाज के लोगों को एक ऐसे साझा मंच से जोड़ा जाए, जहाँ शिक्षा, सामाजिक सहयोग, जरूरतमंद परिवारों की सहायता, महिला स्वावलंबन, युवाओं के विकास और समाज की मूलभूत आवश्यकताओं के लिए मिलकर काम किया जा सके।</p>
            <p>हमारा विश्वास है कि समाज की वास्तविक उन्नति केवल विचारों से नहीं, बल्कि संगठित प्रयासों, आपसी सहयोग, पारदर्शिता और सेवा के माध्यम से होती है। ट्रस्ट का उद्देश्य समाज के लोगों को जोड़ना, जरूरतमंदों तक सहायता पहुँचाना और आने वाली पीढ़ियों के लिए बेहतर अवसर तैयार करना है।</p>
            <p class="lead">हमारा उद्देश्य — समाज का सम्मान, हर परिवार का सहयोग और हर पीढ़ी का विकास।</p>
        </div>
    </section>

    <section class="section" id="gallery">
        <div class="section-head">
            <div>
                <h2>समाज की झलक</h2>
                <p class="muted">कार्यक्रम, बैठक और साझा प्रयास की कुछ तस्वीरें।</p>
            </div>
        </div>
        <div class="home-gallery">
            <figure class="home-shot wide">
                <img src="{{ asset('images/bhumi-pujan-banner.jpg') }}" alt="श्री राम मंदिर निर्माण भूमिपूजन — लंगापुरा आष्टा" loading="lazy">
            </figure>
            @forelse (($gallery ?? []) as $media)
                <figure class="home-shot">
                    <img src="{{ $media->url() }}" alt="{{ $media->title ?: 'समाज' }}" loading="lazy">
                </figure>
            @empty
                <figure class="home-shot"><img src="{{ asset('images/home-g4.jpeg') }}" alt="समाज की बैठक" loading="lazy"></figure>
                <figure class="home-shot"><img src="{{ asset('images/home-g1.jpeg') }}" alt="समाज कार्यक्रम" loading="lazy"></figure>
                <figure class="home-shot"><img src="{{ asset('images/home-g2.jpeg') }}" alt="स्वागत और अभिनंदन" loading="lazy"></figure>
                <figure class="home-shot"><img src="{{ asset('images/home-g3.jpeg') }}" alt="सामूहिक सम्मान" loading="lazy"></figure>
                <figure class="home-shot"><img src="{{ asset('images/home-g5.jpeg') }}" alt="ट्रस्ट बैठक" loading="lazy"></figure>
                <figure class="home-shot"><img src="{{ asset('images/home-g6.jpeg') }}" alt="समाज सेवा" loading="lazy"></figure>
                <figure class="home-shot"><img src="{{ asset('images/home-g7.jpeg') }}" alt="समाज कार्यक्रम" loading="lazy"></figure>
                <figure class="home-shot"><img src="{{ asset('images/home-g8.jpeg') }}" alt="समाज मिलन" loading="lazy"></figure>
            @endforelse
        </div>
        <div class="home-video-wrap">
            <h3>एक झलक वीडियो में</h3>
            <video class="home-video" controls playsinline preload="metadata" poster="{{ ($gallery[0] ?? null)?->url() ?? asset('images/home-g4.jpeg') }}">
                <source src="{{ ($homeVideo ?? null)?->url() ?? asset('images/home-story.mp4') }}" type="video/mp4">
            </video>
        </div>
    </section>

    <section class="section" id="registration">
        <div class="section-head">
            <div>
                <h2>पंजीयन प्रमाण पत्र</h2>
                <p class="muted">मध्य प्रदेश शासन द्वारा पंजीकृत समिति — भरोसे और पारदर्शिता का प्रमाण।</p>
            </div>
        </div>
        <div class="reg-cert-panel">
            <div class="reg-cert-copy">
                <p class="reg-cert-kicker">शासकीय पंजीयन</p>
                <h3>श्री राम फूलमाली समाज कल्याण समिति, आष्टा</h3>
                <ul class="check">
                    <li>पंजीयन क्रमांक: <strong>01/02/03/35021/19</strong></li>
                    <li>पंजीयन तिथि: <strong>23 फरवरी 2019</strong></li>
                    <li>अधिनियम: मध्य प्रदेश सोसायटी रजिस्ट्रीकरण अधिनियम, 1973</li>
                    <li>पता: वार्ड नं. 6, लंगापुरा, आष्टा, जिला सीहोर (म.प्र.) 466116</li>
                </ul>
                <a class="btn btn-gold" href="{{ asset('images/registration-certificate.jpg') }}" target="_blank" rel="noopener">पूर्ण प्रमाण पत्र देखें</a>
            </div>
            <figure class="reg-cert-frame">
                <a href="{{ asset('images/registration-certificate.jpg') }}" target="_blank" rel="noopener" aria-label="पंजीयन प्रमाण पत्र बड़ा देखें">
                    <img src="{{ asset('images/registration-certificate.jpg') }}" alt="समिति का पंजीयन प्रमाण पत्र — श्री राम फूलमाली समाज कल्याण समिति आष्टा" loading="lazy">
                </a>
                <figcaption>सरकारी डिजिटल हस्ताक्षर सहित प्रमाणित दस्तावेज़</figcaption>
            </figure>
        </div>
    </section>

    <section class="section" id="mission">
        <div class="section-head">
            <div>
                <h2>मिशन और विजन</h2>
                <p class="muted">ट्रस्ट क्यों बन रहा है, और समाज को आगे चलकर कैसा देखना चाहता है।</p>
            </div>
        </div>
        <div class="trust-grid two-col mission-vision-container">
            <article class="trust">
                <h3>मिशन</h3>
                <p>फूल माली बागवान समाज में एकता, शिक्षा, स्वावलंबन, सामाजिक सुरक्षा और सेवा की भावना को मजबूत करना। लोग अपनी क्षमता के अनुसार योगदान दें, और सामूहिक प्रयास से समाज के लिए उपयोगी काम हों।</p>
                <p>शिक्षा से वंचित बच्चों को अवसर, जरूरतमंद परिवारों को सहयोग, सामूहिक विवाह जैसे आयोजन, महिलाओं और युवाओं को आत्मनिर्भरता के रास्ते, और सामुदायिक सुविधाओं की दिशा में काम। हर गतिविधि का उद्देश्य साफ हो, प्रबंधन जिम्मेदार हो, और काम लागू कानून के अनुरूप हो।</p>
            </article>
            <article class="trust">
                <h3>विजन</h3>
                <p>ऐसा संगठित, शिक्षित, आत्मनिर्भर और सहयोगी समाज, जहाँ:</p>
                <ul class="check">
                    <li>हर बच्चे को शिक्षा और आगे बढ़ने का अवसर मिले।</li>
                    <li>कठिनाई के कारण कोई परिवार जरूरी सामाजिक आयोजन या सुविधा से वंचित न रहे।</li>
                    <li>महिलाओं को प्रशिक्षण और अवसर मिलें, युवाओं को कौशल और दिशा मिले।</li>
                    <li>बुजुर्गों, दिव्यांगजनों और जरूरतमंद परिवारों को सम्मान के साथ सहायता मिले।</li>
                    <li>समाज के पास अपने कार्यक्रमों और सेवा के लिए सामुदायिक सुविधाएँ हों।</li>
                </ul>
            </article>
        </div>
    </section>

    <section class="section" id="nature">
        <div class="section-head">
            <h2>ट्रस्ट की प्रकृति</h2>
        </div>
        <div class="trust-grid">
            <article class="trust"><h3>जनकल्याण</h3><p>काम शिक्षा, सामाजिक सहायता, सेवा, कौशल और सामुदायिक सुविधाओं पर केंद्रित रहेगा।</p></article>
            <article class="trust"><h3>गैर-लाभकारी उद्देश्य</h3><p>आय और संसाधन वैध उद्देश्यों के लिए इस्तेमाल होंगे। इन्हें निजी लाभ बाँटने का साधन नहीं बनाया जाएगा, सिवाय कानून में अनुमत भुगतान के।</p></article>
            <article class="trust"><h3>पारदर्शिता</h3><p>दान, खर्च, रसीद और परियोजना-वार लेखों का रिकॉर्ड रखा जाएगा। लेखांकन और ऑडिट लागू नियमों के अनुसार होंगे।</p></article>
            <article class="trust"><h3>कानून के अनुरूप</h3><p>संचालन पंजीकृत डीड, लागू कानून और जरूरी अनुमतियों के अनुसार होगा। कोई सुविधा वेबसाइट पर चालू तभी लिखी जाएगी, जब वह सच में शुरू हो चुकी हो।</p></article>
        </div>
    </section>

    <section class="section" id="aims">
        <div class="section-head">
            <div>
                <h2>हम यह काम किसलिए कर रहे हैं?</h2>
                <p class="muted">मकसद योजनाएँ बनाना नहीं, समाज की असली जरूरत पहचानकर उसके लिए एक भरोसेमंद मंच तैयार करना है।</p>
            </div>
        </div>
        <div class="aim-grid">
            <article class="panel"><span class="num" style="background:#0b3f91">1</span><h3>समाज को एक मंच पर जोड़ना</h3><p>अलग-अलग परिवार एक साझा व्यवस्था से जुड़ें, ताकि सामाजिक काम, सहायता और विकास में मिलकर भाग ले सकें।</p></article>
            <article class="panel"><span class="num" style="background:#7c3aed">2</span><h3>शिक्षा और अवसर</h3><p>बच्चों और युवाओं को शिक्षा, मार्गदर्शन और कौशल से जोड़ना, ताकि वे अपना भविष्य बेहतर बना सकें।</p></article>
            <article class="panel"><span class="num" style="background:#15803d">3</span><h3>जरूरतमंदों की सहायता</h3><p>आर्थिक कठिनाई में परिवारों, बुजुर्गों और जरूरतमंद लोगों तक योजनाबद्ध सहायता पहुँचाने का प्रयास।</p></article>
            <article class="panel"><span class="num" style="background:#db2777">4</span><h3>आत्मनिर्भरता</h3><p>महिलाओं और युवाओं को प्रशिक्षण, कौशल और रोजगार की जानकारी से जोड़ना।</p></article>
            <article class="panel"><span class="num" style="background:#b45309">5</span><h3>सेवा को नियमित बनाना</h3><p>सामाजिक काम को एक अवसर तक सीमित न रखना। जरूरत और संसाधन के अनुसार निरंतर सेवा की व्यवस्था बनाना।</p></article>
        </div>
    </section>

    <section class="section" id="projects">
        <div class="section-head">
            <div>
                <h2>हमारे 10 प्रोजेक्ट</h2>
                <p class="muted">क्रम और स्थिति एडमिन नियंत्रित करता है। विवरण और दान बटन केवल Running प्रोजेक्ट पर दिखते हैं।</p>
            </div>
        </div>
        @include('partials.projects', ['projects' => $projects, 'style' => 'cards'])
    </section>

    @if (($runningProjects ?? collect())->isNotEmpty())
        <section class="section" id="running-project">
            <div class="section-head">
                <div>
                    <h2>वर्तमान Running प्रोजेक्ट</h2>
                    <p class="muted">अभी सहयोग के लिए खुला।</p>
                </div>
            </div>
            @foreach ($runningProjects as $rp)
                <article class="service-now-card" style="margin-bottom:16px;">
                    <div class="service-now-media">
                        @if ($rp->imageUrl())
                            <img src="{{ $rp->imageUrl() }}" alt="{{ $rp->title_hi }}" loading="lazy">
                        @endif
                        <span class="service-now-badge">Running</span>
                    </div>
                    <div class="service-now-body">
                        <h3>{{ $rp->title_hi }}</h3>
                        <p>{{ $rp->summary_hi }}</p>
                        @if ($rp->progress_hi)<p>{{ $rp->progress_hi }}</p>@endif
                        <a class="btn btn-gold" href="{{ url('/donate') }}">सहयोग करें (Donate Now)</a>
                    </div>
                </article>
            @endforeach
        </section>
    @endif

    <section class="section" id="honoured-donors">
        <div class="section-head">
            <div>
                <h2>हमारे सम्मानित दानदाता</h2>
                <p class="muted">रसीद क्रमांक के बढ़ते क्रम में।</p>
            </div>
        </div>
        <div class="panel" style="overflow:auto;">
            <table class="data-table" style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr>
                        <th style="padding:8px;text-align:left;">क्र.</th>
                        <th style="padding:8px;text-align:left;">नाम</th>
                        <th style="padding:8px;text-align:left;">फोटो</th>
                        <th style="padding:8px;text-align:left;">रसीद</th>
                        <th style="padding:8px;text-align:left;">राशि</th>
                        <th style="padding:8px;text-align:left;">मोबाइल</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse (($donors ?? []) as $i => $d)
                        <tr>
                            <td style="padding:8px;">{{ $i + 1 }}</td>
                            <td style="padding:8px;">{{ $d->displayName() }}</td>
                            <td style="padding:8px;">@if($d->donorPhotoUrl())<img src="{{ $d->donorPhotoUrl() }}" alt="" style="width:40px;height:40px;object-fit:cover;border-radius:50%;">@else — @endif</td>
                            <td style="padding:8px;">{{ $d->receipt_no }}</td>
                            <td style="padding:8px;">₹ {{ number_format($d->amount) }}</td>
                            <td style="padding:8px;">{{ $d->publicMobile() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="padding:12px;" class="muted">अभी सूची खाली है।</td></tr>
                    @endforelse
                </tbody>
            </table>
            <p style="padding:12px;"><a href="{{ url('/transparency') }}">पूरी पारदर्शिता सूची →</a></p>
        </div>
    </section>

    <section class="section" id="smriti">
        <div class="section-head">
            <div>
                <h2>पुण्य स्मृति में समर्पित सहयोग</h2>
                <p class="muted">सामान्य दान सूची से अलग सम्मान।</p>
            </div>
        </div>
        <div class="stack">
            @forelse (($smritiDonations ?? []) as $s)
                <article class="panel">
                    <h3>स्व. {{ $s->departed_name }} की पुण्य स्मृति में</h3>
                    <p>{{ $s->donor_name }} द्वारा सहयोग समर्पित।</p>
                    @if ($s->kind === 'cash')
                        <p>राशि: ₹ {{ number_format((int) $s->amount) }}</p>
                    @else
                        <p>वस्तु: {{ $s->item_name }} — {{ $s->item_detail }}</p>
                    @endif
                    @if ($s->receipt_no)<p>रसीद: {{ $s->receipt_no }}</p>@endif
                    @if ($s->donated_on)<p class="fine">{{ $s->donated_on->format('d-m-Y') }}</p>@endif
                </article>
            @empty
                <p class="muted">अभी स्मृति सहयोग की प्रविष्टि नहीं है।</p>
            @endforelse
        </div>
    </section>

    <section class="section" id="home-news">
        <div class="section-head"><div><h2>समाचार</h2><p class="muted">एडमिन द्वारा प्रकाशित।</p></div></div>
        <div class="stack">
            @forelse (($newsPosts ?? []) as $post)
                <article class="news-card">
                    <h3>{{ $post->title_hi }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit($post->body_hi, 180) }}</p>
                </article>
            @empty
                <p class="muted">अभी कोई समाचार नहीं।</p>
            @endforelse
            <p><a class="btn btn-line" href="{{ url('/news') }}">सभी समाचार</a></p>
        </div>
    </section>
    <section class="section" id="method">
        <div class="section-head"><h2>हम कैसे काम करेंगे</h2></div>
        <ol class="steps">
            <li class="step"><span>1</span><h3>संगठन</h3><p>इच्छुक लोगों को जोड़ना, सुझाव लेना और सेवा में भागीदारी का रास्ता बनाना।</p></li>
            <li class="step"><span>2</span><h3>जरूरत और योजना</h3><p>हर प्रोजेक्ट के लिए काम, जिम्मेदारी, पात्रता और संसाधन तय करना।</p></li>
            <li class="step"><span>3</span><h3>आधिकारिक शुरुआत</h3><p>अनुमति, संसाधन और तैयारी पूरी होने पर ही प्रोजेक्ट Running करना।</p></li>
            <li class="step"><span>4</span><h3>हिसाब</h3><p>दान और रसीद का मास्टर रिकॉर्ड, प्रोजेक्ट-वार लेखे।</p></li>
            <li class="step"><span>5</span><h3>समीक्षा</h3><p>प्रगति और जरूरत देखकर सेवा की गुणवत्ता सुधारना।</p></li>
        </ol>
    </section>

    <section class="section" id="clear">
        <div class="section-head">
            <div>
                <h2>दान — साफ बात</h2>
                <p class="muted">भरोसा यहीं से बनता है। सहयोग अपनी इच्छा से दें।</p>
            </div>
        </div>
        <div class="aim-grid">
            <article class="panel"><h3>राशि दान</h3><p>आप अपनी इच्छा के अनुसार कोई भी राशि दान कर सकते हैं। सत्यापित भुगतान के बाद रसीद मिलेगी।</p></article>
            <article class="panel"><h3>वस्तु दान</h3><p>तेल, घी, सरसों, सीमेंट, बजरी, अनाज, कपड़े — जो भी देना हो, सूची भेजें। समिति संपर्क करेगी।</p></article>
            <article class="panel"><h3>अभी की स्थिति</h3><p>दान पेज खुला है। राशि और वस्तु दोनों विकल्प उपलब्ध हैं।</p></article>
        </div>
    </section>

    <section class="section">
        <div class="section-head"><h2>हमारी प्रतिबद्धता</h2></div>
        <div class="trust-grid">
            <article class="trust"><h3>सेवा</h3><p>जरूरत समझकर सहयोग के अवसर बनाना।</p></article>
            <article class="trust"><h3>पारदर्शिता</h3><p>आय, दान, खर्च और प्रोजेक्ट का रिकॉर्ड व्यवस्थित रखना।</p></article>
            <article class="trust"><h3>शिक्षा और विकास</h3><p>पढ़ाई, कौशल और आत्मनिर्भरता को बढ़ावा देना।</p></article>
            <article class="trust"><h3>जवाबदेही</h3><p>नियम, प्रक्रिया और जिम्मेदार प्रबंधन के अनुसार काम करना।</p></article>
        </div>
    </section>

    <section class="section" id="home-contact">
        <div class="section-head">
            <div>
                <h2>संपर्क</h2>
                <p class="muted">फोन या ईमेल से सीधे जुड़ें।</p>
            </div>
        </div>
        <div class="home-contact-row">
            <a class="home-contact-card" href="tel:+919111330687">
                <span class="home-contact-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.6a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.5-1.1a2 2 0 0 1 2.1-.4c.8.3 1.7.5 2.6.6A2 2 0 0 1 22 16.9z"/></svg>
                </span>
                <span>
                    <strong>मोबाइल</strong>
                    <em>91113 30687</em>
                </span>
            </a>
            <a class="home-contact-card" href="mailto:shriramkalyansamiti@gmail.com">
                <span class="home-contact-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><path d="m22 6-10 7L2 6"/></svg>
                </span>
                <span>
                    <strong>ईमेल</strong>
                    <em>shriramkalyansamiti@gmail.com</em>
                </span>
            </a>
        </div>
    </section>

    <section class="closing">
        <h2>आइए, मिलकर समाज के उज्ज्वल भविष्य की नींव रखें</h2>
        <p>जब लोग एक उद्देश्य के लिए साथ आते हैं, तो अच्छे बदलाव की गुंजाइश बढ़ती है। आपका सुझाव, समय, अनुभव और सेवा इन प्रयासों को दिशा दे सकते हैं।</p>
        <p class="lead" style="color:#ffe08a;">एकता हमारी शक्ति है। सेवा हमारा संकल्प है। समाज का विकास हमारा उद्देश्य है।</p>
        <div class="closing-contact">
            <a class="btn btn-gold" href="tel:+919111330687">91113 30687</a>
            <a class="btn btn-line" href="mailto:shriramkalyansamiti@gmail.com" style="background:#fff;color:#0b3f91;">ईमेल भेजें</a>
        </div>
    </section>
    </div>
    <div class="lang-en website-home bento-grid">
        @include('website.home-en')
    </div>
    <div class="website-home feedback-shell">
        @include('partials.feedback')
    </div>
@endsection

