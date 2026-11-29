@php
    $projects = [
        ['slug' => 'yuva', 'no' => '1', 'title' => 'सामुदायिक युवा सम्मेलन', 'title_en' => 'Community youth conference', 'lead' => 'युवा शक्ति – समाज की नई दिशा', 'lead_en' => 'Young people, a new direction', 'text' => 'शिक्षित, संगठित और सक्षम युवा ही समृद्ध समाज का आधार हैं। सम्मेलन शिक्षा, रोजगार और सेवा से युवाओं को जोड़ता है।', 'text_en' => 'Educated, organised and capable young people are the base of a prosperous community. The conference connects them with education, work and service.', 'color' => '#e03131'],
        ['slug' => 'dharamshala', 'no' => '2', 'title' => 'सामाजिक धर्मशाला', 'title_en' => 'Community dharamshala', 'lead' => 'हमारी अपनी धर्मशाला', 'lead_en' => 'Our own dharamshala', 'text' => 'यात्रियों के विश्राम, विवाह कार्यक्रम और अंतिम संस्कार में समाज की अपनी धर्मशाला साथ देती है।', 'text_en' => 'The community’s own dharamshala is meant for travellers, wedding gatherings and last rites.', 'color' => '#0b3f91'],
        ['slug' => 'vivah', 'no' => '3', 'title' => 'सामुदायिक विवाह सम्मेलन', 'title_en' => 'Community marriage conference', 'lead' => 'बेटियों के विवाह में समाज का साथ', 'lead_en' => 'The community stands with daughters’ weddings', 'text' => 'जरूरतमंद परिवारों की बेटियों के सामूहिक विवाह में सहयोग, सम्मान और साझेदारी।', 'text_en' => 'Support, dignity and partnership for the weddings of daughters from families in need.', 'color' => '#d97706'],
        ['slug' => 'ann', 'no' => '4', 'title' => 'दैनिक भंडार (अन्न सेवा)', 'title_en' => 'Daily kitchen (food service)', 'lead' => 'निःशुल्क भोजन सेवा', 'lead_en' => 'A free food service', 'text' => 'भूखे और जरूरतमंद लोगों तक रोज अन्न पहुँचाना इस प्रोजेक्ट का उद्देश्य है।', 'text_en' => 'The aim is to take food each day to people who are hungry or in need.', 'color' => '#15803d'],
        ['slug' => 'shiksha', 'no' => '5', 'title' => 'शिक्षा सहायता', 'title_en' => 'Education support', 'lead' => 'पढ़ाई बीच में न रुके', 'lead_en' => 'Studies should not stop', 'text' => 'गरीब और प्रतिभावान विद्यार्थियों की फीस, किताब और पढ़ाई में मदद।', 'text_en' => 'Help with fees, books and studies for students who need support.', 'color' => '#7c3aed'],
        ['slug' => 'mahila', 'no' => '6', 'title' => 'महिला सशक्तिकरण', 'title_en' => 'Women’s empowerment', 'lead' => 'कौशल और स्वावलंबन', 'lead_en' => 'Skill and self-reliance', 'text' => 'सिलाई, छोटे उद्यम और स्वरोजगार से महिलाओं को आत्मनिर्भर बनाने का प्रयास।', 'text_en' => 'An effort to help women become self-reliant through stitching, small enterprise and self-employment.', 'color' => '#db2777'],
        ['slug' => 'gaushala', 'no' => '7', 'title' => 'गौशाला एवं पशु सेवा', 'title_en' => 'Gaushala and animal care', 'lead' => 'गौ संरक्षण और पशु सेवा', 'lead_en' => 'Cow protection and animal care', 'text' => 'गौशाला, चारा, उपचार और पशुओं की देखभाल में समाज का सहयोग।', 'text_en' => 'Community support for a gaushala, fodder, treatment and care of animals.', 'color' => '#0891b2'],
        ['slug' => 'vriddh', 'no' => '8', 'title' => 'वृद्धाश्रम (वरिष्ठ सेवा)', 'title_en' => 'Home for elders', 'lead' => 'वरिष्ठ जनों का सम्मान', 'lead_en' => 'Respect for elders', 'text' => 'बुजुर्गों के रहने, भोजन और देखभाल में सहायता। अनुभव हमारा सहारा है।', 'text_en' => 'Support for elders’ stay, food and care. Their experience is our strength.', 'color' => '#b45309'],
        ['slug' => 'kalyan', 'no' => '9', 'title' => 'समाज कल्याण एवं राहत कार्य', 'title_en' => 'Welfare and relief', 'lead' => 'संकट में समाज साथ हो', 'lead_en' => 'The community stands together in a crisis', 'text' => 'स्वास्थ्य शिविर, आपदा राहत और अन्य सामूहिक मदद के कार्य।', 'text_en' => 'Health camps, disaster relief and other collective help.', 'color' => '#4f46e5'],
    ];
    $style = $style ?? 'cards';
@endphp

@if ($style === 'tiles')
    <div class="tile-grid">
        @foreach ($projects as $project)
            <a class="tile" style="background: {{ $project['color'] }}" href="{{ url('/app/projects') }}#{{ $project['slug'] }}">
                <span class="tile-no">{{ $project['no'] }}</span>
                <span class="lang-hi">{{ $project['title'] }}</span><span class="lang-en">{{ $project['title_en'] }}</span>
            </a>
        @endforeach
    </div>
@elseif ($style === 'rows')
    <div class="app-list">
        @foreach ($projects as $project)
            <a id="{{ $project['slug'] }}" class="app-row" href="{{ url('/app/donate') }}?project={{ $project['slug'] }}">
                <span class="num" style="background: {{ $project['color'] }}">{{ $project['no'] }}</span>
                <span>
                    <strong><span class="lang-hi">{{ $project['title'] }}</span><span class="lang-en">{{ $project['title_en'] }}</span></strong><br>
                    <small><span class="lang-hi">{{ $project['lead'] }}</span><span class="lang-en">{{ $project['lead_en'] }}</span></small>
                </span>
            </a>
        @endforeach
    </div>
@elseif ($style === 'picks')
    <input type="hidden" data-project-input value="{{ $projects[0]['slug'] }}">
    <div class="project-picks">
        @foreach ($projects as $project)
            <button class="project-pick {{ $loop->first ? 'is-selected' : '' }}" type="button" data-project-card="{{ $project['slug'] }}">
                {{ $project['no'] }}. <span class="lang-hi">{{ $project['title'] }}</span><span class="lang-en">{{ $project['title_en'] }}</span>
                <small><span class="lang-hi">{{ $project['lead'] }}</span><span class="lang-en">{{ $project['lead_en'] }}</span></small>
            </button>
        @endforeach
    </div>
@else
    <div class="project-grid">
        @foreach ($projects as $project)
            <article id="{{ $project['slug'] }}" class="project-card">
                <div class="project-top">
                    <span class="num" style="background: {{ $project['color'] }}">{{ $project['no'] }}</span>
                    <div>
                        <h3><span class="lang-hi">{{ $project['title'] }}</span><span class="lang-en">{{ $project['title_en'] }}</span></h3>
                        <p class="lead"><span class="lang-hi">{{ $project['lead'] }}</span><span class="lang-en">{{ $project['lead_en'] }}</span></p>
                    </div>
                </div>
                <p><span class="lang-hi">{{ $project['text'] }}</span><span class="lang-en">{{ $project['text_en'] }}</span></p>
                <div class="card-actions">
                    <a class="btn btn-line" href="{{ url('/projects') }}#{{ $project['slug'] }}"><span class="lang-hi">विवरण देखें</span><span class="lang-en">View details</span></a>
                    <a class="btn btn-red" href="{{ url('/donate') }}?project={{ $project['slug'] }}"><span class="lang-hi">सहयोग करें</span><span class="lang-en">Contribute</span></a>
                </div>
            </article>
        @endforeach
    </div>
@endif
