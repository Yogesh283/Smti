<section class="section services-showcase" id="services">
    <div class="section-head">
        <div>
            <h2><span class="lang-hi">हमारी सेवाएँ</span><span class="lang-en">Our services</span></h2>
            <p class="muted"><span class="lang-hi">हर सेवा के लिए अलग झलक — विवाह, शिक्षा और अन्य सामाजिक सेवाएँ।</span><span class="lang-en">A separate look for each service — marriage, education and other community work.</span></p>
        </div>
    </div>

    <a class="service-now-card" href="{{ url('/donate') }}" id="service-ram-mandir">
        <div class="service-now-media">
            <img src="{{ asset('images/services/ram-mandir.jpg') }}" alt="श्री राम मंदिर निर्माण" loading="lazy">
            <span class="service-now-badge">
                <span class="lang-hi">अभी चल रहा है</span>
                <span class="lang-en">Currently working</span>
            </span>
        </div>
        <div class="service-now-body">
            <p class="service-lead lang-hi">मुख्य कार्य</p>
            <p class="service-lead lang-en">Main work</p>
            <h3 class="lang-hi">श्री राम मंदिर निर्माण</h3>
            <h3 class="lang-en">Shri Ram Mandir construction</h3>
            <p class="lang-hi">लंगापुरा आष्टा में मंदिर निर्माण हेतु सहयोग — राशि या वस्तु दान से जुड़ें।</p>
            <p class="lang-en">Support Mandir construction at Langapura Ashta — donate money or materials.</p>
            <span class="btn btn-gold service-now-cta">
                <span class="lang-hi">अब सहयोग करें</span>
                <span class="lang-en">Support now</span>
            </span>
        </div>
    </a>

    <div class="service-grid">
        @php
            $services = [
                ['id' => 'membership', 'img' => 'membership', 'hi' => ['title' => 'सहयोग एवं दान', 'lead' => 'जो चाहें उतना दें', 'desc' => 'राशि या वस्तु — जो भी सहयोग देना चाहें स्वयं लिखें।'], 'en' => ['title' => 'Support & donate', 'lead' => 'Give what you wish', 'desc' => 'Money or items — write yourself whatever you wish to give.']],
                ['id' => 'vivah', 'img' => 'vivah', 'hi' => ['title' => 'सामूहिक विवाह', 'lead' => 'सम्मान और संबल', 'desc' => 'पात्र परिवारों के लिए सादगीपूर्ण सामूहिक विवाह सहयोग।'], 'en' => ['title' => 'Community marriages', 'lead' => 'Dignity and support', 'desc' => 'Simple, dignified mass-marriage support for eligible families.']],
                ['id' => 'shiksha', 'img' => 'shiksha', 'hi' => ['title' => 'शिक्षा एवं छात्रवृत्ति', 'lead' => 'पढ़ाई जारी रहे', 'desc' => 'विद्यार्थियों को शिक्षा सामग्री और मार्गदर्शन सहायता।'], 'en' => ['title' => 'Education & scholarships', 'lead' => 'Keep studies going', 'desc' => 'Study material and guidance support for students.']],
                ['id' => 'dharamshala', 'img' => 'dharamshala', 'hi' => ['title' => 'धर्मशाला', 'lead' => 'सामुदायिक स्थान', 'desc' => 'बैठक, कार्यक्रम और सामाजिक गतिविधियों का केंद्र।'], 'en' => ['title' => 'Dharamshala', 'lead' => 'Community space', 'desc' => 'A hub for meetings, programmes and community activities.']],
                ['id' => 'ann', 'img' => 'ann', 'hi' => ['title' => 'अन्न सेवा', 'lead' => 'भोजन और सम्मान', 'desc' => 'जरूरतमंदों के लिए नियमित भोजन सहायता की दिशा।'], 'en' => ['title' => 'Food service', 'lead' => 'Meals with dignity', 'desc' => 'Towards regular meal support for people in need.']],
                ['id' => 'mahila', 'img' => 'mahila', 'hi' => ['title' => 'महिला स्वावलंबन', 'lead' => 'कौशल और अवसर', 'desc' => 'प्रशिक्षण, स्वरोजगार जानकारी और आत्मनिर्भरता।'], 'en' => ['title' => 'Women’s self-reliance', 'lead' => 'Skills and opportunity', 'desc' => 'Training, self-employment info and confidence building.']],
                ['id' => 'gaushala', 'img' => 'gaushala', 'hi' => ['title' => 'गौशाला सेवा', 'lead' => 'देखभाल और करुणा', 'desc' => 'पशुओं के संरक्षण और कल्याण का प्रयास।'], 'en' => ['title' => 'Gaushala care', 'lead' => 'Care and compassion', 'desc' => 'Effort for animal protection and welfare.']],
                ['id' => 'vriddh', 'img' => 'vriddh', 'hi' => ['title' => 'वरिष्ठ सेवा', 'lead' => 'सम्मान और अपनापन', 'desc' => 'बुजुर्गों के लिए सहायता और सम्मानजनक जीवन।'], 'en' => ['title' => 'Elder care', 'lead' => 'Respect and belonging', 'desc' => 'Support and dignity for senior citizens.']],
                ['id' => 'kalyan', 'img' => 'kalyan', 'hi' => ['title' => 'परिवार सहायता', 'lead' => 'कठिन समय में साथ', 'desc' => 'पात्र परिवारों तक योजनाबद्ध सहयोग पहुँचाना।'], 'en' => ['title' => 'Family welfare', 'lead' => 'Support in hard times', 'desc' => 'Planned support for eligible families.']],
            ];
        @endphp
        @foreach ($services as $service)
            <a class="service-card" href="{{ url('/#'.$service['id']) }}" id="service-{{ $service['id'] }}">
                <div class="service-media">
                    <img class="service-photo" src="{{ asset('images/services/'.$service['img'].'.jpg') }}" alt="" loading="lazy">
                </div>
                <div class="service-body">
                    <p class="service-lead lang-hi">{{ $service['hi']['lead'] }}</p>
                    <p class="service-lead lang-en">{{ $service['en']['lead'] }}</p>
                    <h3 class="lang-hi">{{ $service['hi']['title'] }}</h3>
                    <h3 class="lang-en">{{ $service['en']['title'] }}</h3>
                    <p class="lang-hi">{{ $service['hi']['desc'] }}</p>
                    <p class="lang-en">{{ $service['en']['desc'] }}</p>
                </div>
            </a>
        @endforeach
    </div>
</section>
