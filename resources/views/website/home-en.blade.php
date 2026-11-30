<section class="hero hero-message">
    <div class="hero-banner">
        <p class="kicker">At a glance</p>
        <h1>A shared effort for unity, dignity, service and a brighter future</h1>
    </div>
    <div class="hero-body">
        <p>Our resolve is to bring the people of the Phool Mali Bagwan community onto one shared platform, where education, social support, help for families in need, women’s self-reliance, the growth of young people, and the community’s basic needs can be taken up together.</p>
        <p>We believe a community moves forward through organised effort, mutual help, transparency and service. The Trust exists to connect people, reach those who need support, and prepare better opportunities for the next generation.</p>
        <p class="lead">Our aim — dignity for the community, support for every family, and growth for every generation.</p>
    </div>
</section>

<section class="section" id="gallery-en">
    <div class="section-head">
        <div>
            <h2>A glimpse of the community</h2>
            <p class="muted">A few photos from gatherings, meetings and shared effort.</p>
        </div>
    </div>
    <div class="home-gallery">
        <figure class="home-shot wide home-banner">
            <img src="{{ asset('images/bhumi-pujan-banner.jpg') }}" alt="Shri Ram Mandir Bhumi Pujan — Langapura Ashta" loading="lazy">
        </figure>
        @forelse (($gallery ?? []) as $media)
            <figure class="home-shot">
                <img src="{{ $media->url() }}" alt="{{ $media->title ?: 'Community' }}" loading="lazy">
            </figure>
        @empty
            <figure class="home-shot"><img src="{{ asset('images/home-g4.jpeg') }}" alt="Community gathering" loading="lazy"></figure>
            <figure class="home-shot"><img src="{{ asset('images/home-g1.jpeg') }}" alt="Community programme" loading="lazy"></figure>
            <figure class="home-shot"><img src="{{ asset('images/home-g2.jpeg') }}" alt="Welcome and felicitation" loading="lazy"></figure>
            <figure class="home-shot"><img src="{{ asset('images/home-g3.jpeg') }}" alt="Shared honour" loading="lazy"></figure>
            <figure class="home-shot"><img src="{{ asset('images/home-g5.jpeg') }}" alt="Trust meeting" loading="lazy"></figure>
            <figure class="home-shot"><img src="{{ asset('images/home-g6.jpeg') }}" alt="Community service" loading="lazy"></figure>
            <figure class="home-shot"><img src="{{ asset('images/home-g7.jpeg') }}" alt="Community programme" loading="lazy"></figure>
            <figure class="home-shot"><img src="{{ asset('images/home-g8.jpeg') }}" alt="Community gathering" loading="lazy"></figure>
        @endforelse
    </div>
    <div class="home-video-wrap">
        <h3>One short video</h3>
        <video class="home-video" controls playsinline preload="metadata" poster="{{ ($gallery[0] ?? null)?->url() ?? asset('images/home-g4.jpeg') }}">
            <source src="{{ ($homeVideo ?? null)?->url() ?? asset('images/home-story.mp4') }}" type="video/mp4">
        </video>
    </div>
</section>

<section class="section" id="registration-en">
    <div class="section-head">
        <div>
            <h2>Registration certificate</h2>
            <p class="muted">A society registered by the Government of Madhya Pradesh — proof of trust and transparency.</p>
        </div>
    </div>
    <div class="reg-cert-panel">
        <div class="reg-cert-copy">
            <p class="reg-cert-kicker">Official registration</p>
            <h3>Shri Ram Phoolmali Samaj Kalyan Samiti, Ashta</h3>
            <ul class="check">
                <li>Registration No.: <strong>01/02/03/35021/19</strong></li>
                <li>Date: <strong>23 February 2019</strong></li>
                <li>Act: M.P. Society Registration Act, 1973</li>
                <li>Address: Ward No. 6, Langapura, Ashta, Dist. Sehore (M.P.) 466116</li>
            </ul>
            <a class="btn btn-gold" href="{{ asset('images/registration-certificate.jpg') }}" target="_blank" rel="noopener">View full certificate</a>
        </div>
        <figure class="reg-cert-frame">
            <a href="{{ asset('images/registration-certificate.jpg') }}" target="_blank" rel="noopener" aria-label="Open registration certificate">
                <img src="{{ asset('images/registration-certificate.jpg') }}" alt="Society registration certificate — Shri Ram Phoolmali Samaj Kalyan Samiti Ashta" loading="lazy">
            </a>
            <figcaption>Digitally signed government document</figcaption>
        </figure>
    </div>
</section>

<section class="section" id="mission">
    <div class="section-head">
        <div>
            <h2>Mission and vision</h2>
            <p class="muted">Why the Trust is being formed, and the community it hopes to see.</p>
        </div>
    </div>
    <div class="trust-grid two-col mission-vision-container">
        <article class="trust">
            <h3>Mission</h3>
            <p>To strengthen unity, education, self-reliance, social security and a spirit of service in the Phool Mali Bagwan community. People should be able to contribute according to their capacity, and useful work should be done through collective effort.</p>
            <p>The work includes opportunities for children who lack access to education, support for families in need, gatherings such as a community marriage conference, paths toward self-reliance for women and young people, and community facilities. Each activity should have a clear purpose, responsible management, and conformity with the law.</p>
        </article>
        <article class="trust">
            <h3>Vision</h3>
            <p>An organised, educated, self-reliant and cooperative community, where:</p>
            <ul class="check">
                <li>Every child gets education and a chance to move ahead.</li>
                <li>No family is left out of an essential social occasion or facility only because of hardship.</li>
                <li>Women receive training and opportunity, and young people receive skills and direction.</li>
                <li>Elders, persons with disabilities and families in need receive help with dignity.</li>
                <li>The community has shared facilities for its programmes and service.</li>
            </ul>
        </article>
    </div>
</section>

<section class="section">
    <div class="section-head"><h2>What kind of Trust this is</h2></div>
    <div class="trust-grid">
        <article class="trust"><h3>Public welfare</h3><p>The work stays centred on education, social help, service, skills and community facilities.</p></article>
        <article class="trust"><h3>Not for private profit</h3><p>Income and resources will be used for lawful purposes. They will not be a means of sharing private profit, except payments allowed by law.</p></article>
        <article class="trust"><h3>Transparency</h3><p>Membership, donations, expenses, receipts and project-wise accounts will be recorded. Accounting and audit will follow the applicable rules.</p></article>
        <article class="trust"><h3>Within the law</h3><p>Operations will follow the registered deed, applicable law and required permissions. A facility will be shown as running on the website only after it has actually started.</p></article>
    </div>
</section>

<section class="section">
    <div class="section-head">
        <div>
            <h2>Why we are doing this</h2>
            <p class="muted">The aim is not to draft plans, but to see real needs and build a trustworthy platform for them.</p>
        </div>
    </div>
    <div class="aim-grid">
        <article class="panel"><span class="num" style="background:#0b3f91">1</span><h3>One platform for the community</h3><p>Families join one shared system so they can take part together in social work, help and development.</p></article>
        <article class="panel"><span class="num" style="background:#7c3aed">2</span><h3>Education and opportunity</h3><p>Connect children and young people with education, guidance and skills.</p></article>
        <article class="panel"><span class="num" style="background:#15803d">3</span><h3>Help for those in need</h3><p>A planned effort to reach families, elders and people facing financial hardship.</p></article>
        <article class="panel"><span class="num" style="background:#db2777">4</span><h3>Self-reliance</h3><p>Connect women and young people with training, skills and information about work.</p></article>
        <article class="panel"><span class="num" style="background:#b45309">5</span><h3>Service that continues</h3><p>Social work should not stop at a single occasion. Build an ongoing arrangement according to need and resources.</p></article>
    </div>
</section>

<section class="section" id="projects-en">
    <div class="section-head">
        <div>
            <h2>Our projects</h2>
            <p class="muted">Each card states the purpose, why it is needed, and the benefit to the community. Every project is still in preparation. A donate button will open only when a project is officially declared live.</p>
        </div>
    </div>
    <div class="project-grid projects-grid">
        <article class="project-card" id="membership-en">
            <div class="project-shot"><img src="{{ asset('images/services/membership.svg') }}" alt="" loading="lazy"><img class="project-shot-photo" src="{{ asset('images/services/membership.jpg') }}" alt="" loading="lazy"></div>
            <div class="project-top"><span class="num" style="background:#c8880b">1</span><div><h3>Support & donate</h3><p class="lead">Give what you wish</p></div></div>
            <p><span class="badge">Open</span></p>
            <p><strong>Purpose:</strong> Receive money or item support for community service work.</p>
            <p><strong>Why it is needed:</strong> Every family should be able to contribute according to their capacity — without a fixed fee.</p>
            <details class="more"><summary>Read more</summary>
                <p>Donate any amount. After verified payment you receive a receipt.</p>
                <p>You may also offer items — oil, ghee, mustard, cement, gravel, grain, clothes and more.</p>
                <p><a class="btn btn-gold" href="{{ url('/donate') }}">Open donate page</a></p>
            </details>
        </article>
        <article class="project-card">
            <div class="project-shot"><img src="{{ asset('images/services/vivah.svg') }}" alt="" loading="lazy"><img class="project-shot-photo" src="{{ asset('images/services/vivah.jpg') }}" alt="" loading="lazy"></div>
            <div class="project-top"><span class="num" style="background:#e03131">2</span><div><h3>Community marriage for 101 couples</h3><p class="lead">Dignity and support</p></div></div>
            <p><span class="badge">In preparation</span></p>
            <p><strong>Purpose:</strong> Organise weddings together and support eligible families who need help.</p>
            <p><strong>Why it is needed:</strong> A wedding can put financial and social pressure on a family. A shared event can keep it simple and dignified.</p>
            <details class="more"><summary>Read more</summary>
                <p>The date, eligibility and help will be announced when preparation is complete.</p>
            </details>
        </article>
        <article class="project-card">
            <div class="project-shot"><img src="{{ asset('images/services/dharamshala.svg') }}" alt="" loading="lazy"><img class="project-shot-photo" src="{{ asset('images/services/dharamshala.jpg') }}" alt="" loading="lazy"></div>
            <div class="project-top"><span class="num" style="background:#0b3f91">3</span><div><h3>The community’s own dharamshala</h3><p class="lead">A shared place</p></div></div>
            <p><span class="badge">In preparation</span></p>
            <p><strong>Purpose:</strong> A community place for meetings, social programmes and suitable activities.</p>
            <p><strong>Why it is needed:</strong> Families often cannot find a hall. An orderly building can meet that need.</p>
            <details class="more"><summary>Read more</summary>
                <p>The plan will move in stages according to land, resources and required permission. The site does not claim that a building already exists.</p>
            </details>
        </article>
        <article class="project-card">
            <div class="project-shot"><img src="{{ asset('images/services/ann.svg') }}" alt="" loading="lazy"><img class="project-shot-photo" src="{{ asset('images/services/ann.jpg') }}" alt="" loading="lazy"></div>
            <div class="project-top"><span class="num" style="background:#15803d">4</span><div><h3>Daily langar and food service</h3><p class="lead">Food and dignity</p></div></div>
            <p><span class="badge">In preparation</span></p>
            <p><strong>Purpose:</strong> Develop a regular food service for people who need a meal.</p>
            <p><strong>Why it is needed:</strong> Food is a basic need. Hardship or an emergency can make meal support necessary.</p>
            <details class="more"><summary>Read more</summary>
                <p>The service will start after place, cleanliness, food safety and volunteers are arranged.</p>
            </details>
        </article>
        <article class="project-card">
            <div class="project-shot"><img src="{{ asset('images/services/shiksha.svg') }}" alt="" loading="lazy"><img class="project-shot-photo" src="{{ asset('images/services/shiksha.jpg') }}" alt="" loading="lazy"></div>
            <div class="project-top"><span class="num" style="background:#7c3aed">5</span><div><h3>Education and scholarships</h3><p class="lead">Studies continue</p></div></div>
            <p><span class="badge">In preparation</span></p>
            <p><strong>Purpose:</strong> Help students continue school, obtain materials, and connect with further study.</p>
            <p><strong>Why it is needed:</strong> Lack of money or materials can interrupt a student’s education. Timely help matters.</p>
            <details class="more"><summary>Read more</summary>
                <p>Help will follow clear eligibility and available resources. The site does not claim that scholarships have already been given.</p>
            </details>
        </article>
        <article class="project-card">
            <div class="project-shot"><img src="{{ asset('images/services/mahila.svg') }}" alt="" loading="lazy"><img class="project-shot-photo" src="{{ asset('images/services/mahila.jpg') }}" alt="" loading="lazy"></div>
            <div class="project-top"><span class="num" style="background:#db2777">6</span><div><h3>Women’s self-reliance and skills</h3><p class="lead">Skill and opportunity</p></div></div>
            <p><span class="badge">In preparation</span></p>
            <p><strong>Purpose:</strong> Offer women training, information on self-employment, and a path toward self-reliance.</p>
            <p><strong>Why it is needed:</strong> With skills and a chance, women can take part in economic work according to their ability.</p>
        </article>
        <article class="project-card">
            <div class="project-shot"><img src="{{ asset('images/services/gaushala.svg') }}" alt="" loading="lazy"><img class="project-shot-photo" src="{{ asset('images/services/gaushala.jpg') }}" alt="" loading="lazy"></div>
            <div class="project-top"><span class="num" style="background:#0891b2">7</span><div><h3>Gaushala and animal care</h3><p class="lead">Care and compassion</p></div></div>
            <p><span class="badge">In preparation</span></p>
            <p><strong>Purpose:</strong> Work for the protection and welfare of animals that need care.</p>
            <p><strong>Why it is needed:</strong> Animals need fodder, water, shelter and timely treatment.</p>
        </article>
        <article class="project-card">
            <div class="project-shot"><img src="{{ asset('images/services/vriddh.svg') }}" alt="" loading="lazy"><img class="project-shot-photo" src="{{ asset('images/services/vriddh.jpg') }}" alt="" loading="lazy"></div>
            <div class="project-top"><span class="num" style="background:#b45309">8</span><div><h3>Home and support for elders</h3><p class="lead">Respect and belonging</p></div></div>
            <p><span class="badge">In preparation</span></p>
            <p><strong>Purpose:</strong> Work toward help, care and a dignified life for senior citizens.</p>
            <p><strong>Why it is needed:</strong> Some elders face loneliness, money trouble, or difficulty with daily needs.</p>
            <details class="more"><summary>Read more</summary>
                <p>Needs will be identified first. A residential home will be set up only after resources and permission.</p>
            </details>
        </article>
        <article class="project-card">
            <div class="project-shot"><img src="{{ asset('images/services/kalyan.svg') }}" alt="" loading="lazy"><img class="project-shot-photo" src="{{ asset('images/services/kalyan.jpg') }}" alt="" loading="lazy"></div>
            <div class="project-top"><span class="num" style="background:#4f46e5">9</span><div><h3>Welfare and family support</h3><p class="lead">Company in hard times</p></div></div>
            <p><span class="badge">In preparation</span></p>
            <p><strong>Purpose:</strong> Reach suitable help to eligible families and people in difficulty.</p>
            <p><strong>Why it is needed:</strong> Illness, disaster or a break in livelihood can make short-term help necessary.</p>
        </article>
    </div>
</section>

<section class="section">
    <div class="section-head"><h2>How we will work</h2></div>
    <ol class="steps">
        <li class="step"><span>1</span><h3>Membership</h3><p>Bring willing people together, hear suggestions, and open a way to take part in service.</p></li>
        <li class="step"><span>2</span><h3>Needs and plan</h3><p>Set the work, responsibility, eligibility and resources for each project.</p></li>
        <li class="step"><span>3</span><h3>Official start</h3><p>A project starts only after permission, resources and preparation are in place.</p></li>
        <li class="step"><span>4</span><h3>Accounts</h3><p>Separate records for membership fees and donations, plus receipts and expense papers.</p></li>
        <li class="step"><span>5</span><h3>Review</h3><p>Look at progress and needs, and improve the quality of service.</p></li>
    </ol>
</section>

<section class="section">
    <div class="section-head">
        <div>
            <h2>Donations — stated clearly</h2>
            <p class="muted">Trust is built here. Contribute as you wish.</p>
        </div>
    </div>
    <div class="aim-grid">
        <article class="panel"><h3>Money donation</h3><p>Donate any amount you wish. After verified payment you receive a receipt.</p></article>
        <article class="panel"><h3>Item donation</h3><p>Oil, ghee, mustard, cement, gravel, grain, clothes — send a list. The samiti will contact you.</p></article>
        <article class="panel"><h3>Where things stand</h3><p>The donate page is open for both money and item contributions.</p></article>
    </div>
</section>

<section class="section">
    <div class="section-head"><h2>Our commitments</h2></div>
    <div class="trust-grid">
        <article class="trust"><h3>Service</h3><p>Understand a need and create a way to help.</p></article>
        <article class="trust"><h3>Transparency</h3><p>Keep orderly records of income, donations, expenses and projects.</p></article>
        <article class="trust"><h3>Education and growth</h3><p>Encourage study, skills and self-reliance.</p></article>
        <article class="trust"><h3>Accountability</h3><p>Work by rules, process and responsible management.</p></article>
    </div>
</section>

<section class="section" id="home-contact-en">
    <div class="section-head">
        <div>
            <h2>Contact</h2>
            <p class="muted">Reach us by phone or email.</p>
        </div>
    </div>
    <div class="home-contact-row">
        <a class="home-contact-card" href="tel:+919111330687">
            <span class="home-contact-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.6a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.5-1.1a2 2 0 0 1 2.1-.4c.8.3 1.7.5 2.6.6A2 2 0 0 1 22 16.9z"/></svg>
            </span>
            <span>
                <strong>Mobile</strong>
                <em>91113 30687</em>
            </span>
        </a>
        <a class="home-contact-card" href="mailto:shriramkalyansamiti@gmail.com">
            <span class="home-contact-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><path d="m22 6-10 7L2 6"/></svg>
            </span>
            <span>
                <strong>Email</strong>
                <em>shriramkalyansamiti@gmail.com</em>
            </span>
        </a>
    </div>
</section>

<section class="closing">
    <h2>Let us lay the foundation of a brighter future together</h2>
    <p>When people come together for one purpose, the room for good change grows. Your suggestion, time, experience and service can give these efforts a direction.</p>
    <p class="lead" style="color:#ffe08a;">Unity is our strength. Service is our resolve. The community’s progress is our purpose.</p>
    <div class="closing-contact">
        <a class="btn btn-gold" href="tel:+919111330687">91113 30687</a>
        <a class="btn btn-line" href="mailto:shriramkalyansamiti@gmail.com" style="background:#fff;color:#0b3f91;">Send email</a>
    </div>
</section>
