<section class="section services-showcase" id="services">
    <div class="section-head">
        <div>
            <h2><span class="lang-hi">हमारी सेवाएँ</span><span class="lang-en">Our services</span></h2>
            <p class="muted"><span class="lang-hi">10 प्रोजेक्ट — क्रम और स्थिति एडमिन से।</span><span class="lang-en">10 projects — order and status from admin.</span></p>
        </div>
    </div>

    @php
        $serviceProjects = $projects ?? \App\Models\Project::query()->publicActive()->ordered()->get();
        $running = $serviceProjects->firstWhere('status', 'running');
    @endphp

    @if ($running)
        <a class="service-now-card" href="{{ $running->canDonate() ? url('/donate') : url('/projects/'.$running->slug) }}" id="service-{{ $running->slug }}">
            <div class="service-now-media">
                @if ($running->imageUrl())
                    <img src="{{ $running->imageUrl() }}" alt="{{ $running->title_hi }}" loading="lazy">
                @endif
                <span class="service-now-badge">
                    <span class="lang-hi">अभी चल रहा है</span>
                    <span class="lang-en">Currently working</span>
                </span>
            </div>
            <div class="service-now-body">
                <p class="service-lead lang-hi">मुख्य कार्य</p>
                <p class="service-lead lang-en">Main work</p>
                <h3 class="lang-hi">{{ $running->title_hi }}</h3>
                <h3 class="lang-en">{{ $running->title_en }}</h3>
                <p class="lang-hi">{{ $running->summary_hi }}</p>
                <p class="lang-en">{{ $running->summary_en }}</p>
                @if ($running->canDonate())
                    <span class="btn btn-gold service-now-cta">
                        <span class="lang-hi">अब सहयोग करें</span>
                        <span class="lang-en">Support now</span>
                    </span>
                @endif
            </div>
        </a>
    @endif

    <div class="service-grid">
        @foreach ($serviceProjects as $service)
            @continue($running && $service->id === $running->id)
            <a class="service-card" href="{{ url('/projects/'.$service->slug) }}" id="service-{{ $service->slug }}">
                <div class="service-media">
                    @if ($service->imageUrl())
                        <img class="service-photo" src="{{ $service->imageUrl() }}" alt="" loading="lazy">
                    @endif
                </div>
                <div class="service-body">
                    <p class="service-lead">{{ $service->statusLabelHi() }}</p>
                    <h3 class="lang-hi">{{ $service->title_hi }}</h3>
                    <h3 class="lang-en">{{ $service->title_en }}</h3>
                    <p class="lang-hi">{{ $service->lead_hi }}</p>
                    <p class="lang-en">{{ $service->lead_en }}</p>
                </div>
            </a>
        @endforeach
    </div>
</section>
