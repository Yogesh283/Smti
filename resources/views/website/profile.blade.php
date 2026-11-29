@extends('layouts.website')

@section('title', 'प्रोफाइल')

@section('content')
    @php
        $user = auth()->user();
        $photo = $profile?->photoUrl();
        $initial = mb_strtoupper(mb_substr($user->name, 0, 1));
        $hasPhoto = (bool) $photo;
        $hasCard = $hasPhoto && filled($profile?->member_code);
        $profileFilled = $profile?->isFilled() ?? false;
        $showFormOpen = (! $profileFilled) || $errors->any() || session('open_edit');
    @endphp

    <section class="li-profile">
        <div class="li-cover"></div>
        <div class="li-card">
            <div class="li-top">
                @if ($photo)
                    <img class="li-avatar" src="{{ $photo }}" alt="{{ $user->name }}">
                @else
                    <div class="li-avatar li-avatar-fallback">{{ $initial }}</div>
                @endif
                <div class="li-identity">
                    <h1>{{ $user->name }}</h1>
                    <p class="li-headline">
                        @if ($profile?->rank)
                            <span class="lang-hi">{{ $profile->rankLabelHi() }}</span>
                            <span class="lang-en">{{ $profile->rankLabelEn() }}</span>
                            ·
                        @endif
                        @if ($profile?->headline)
                            {{ $profile->headline }}
                        @elseif ($profile?->occupation)
                            {{ $profile->occupation }}
                        @else
                            <span class="lang-hi">समिति सदस्य</span><span class="lang-en">Samiti member</span>
                        @endif
                    </p>
                    <p class="li-meta muted">
                        @if ($profile?->locationLine())
                            {{ $profile->locationLine() }} ·
                        @endif
                        @if ($profile?->member_code)
                            <span class="lang-hi">सदस्य कोड {{ $profile->member_code }}</span>
                            <span class="lang-en">Member code {{ $profile->member_code }}</span>
                        @else
                            <span class="lang-hi">फोटो लगाकर आईडी कार्ड बनाएँ</span>
                            <span class="lang-en">Add a photo to create your ID card</span>
                        @endif
                    </p>
                    <div class="li-actions">
                        @if ($hasCard)
                            <a class="btn btn-blue" href="{{ url('/member') }}"><span class="lang-hi">आईडी कार्ड देखें</span><span class="lang-en">View ID card</span></a>
                            <a class="btn btn-line" href="{{ url('/member') }}#download"><span class="lang-hi">डाउनलोड</span><span class="lang-en">Download</span></a>
                        @endif
                        <button class="btn btn-line" type="button" data-edit-toggle aria-expanded="{{ $showFormOpen ? 'true' : 'false' }}">
                            <span class="lang-hi">प्रोफाइल संपादित करें</span>
                            <span class="lang-en">Edit profile</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="li-grid">
                <article class="li-panel">
                    <h2><span class="lang-hi">परिचय</span><span class="lang-en">About</span></h2>
                    @if ($profile?->about)
                        <p>{{ $profile->about }}</p>
                    @else
                        <p class="muted"><span class="lang-hi">अभी परिचय नहीं जोड़ा गया। Edit पर क्लिक करके जोड़ें।</span><span class="lang-en">No about text yet. Click Edit to add it.</span></p>
                    @endif
                </article>

                <article class="li-panel">
                    <h2><span class="lang-hi">संपर्क व विवरण</span><span class="lang-en">Contact & details</span></h2>
                    <ul class="li-list">
                        <li><strong><span class="lang-hi">रैंक</span><span class="lang-en">Rank</span>:</strong>
                            <span class="lang-hi">{{ $profile?->rankLabelHi() }}</span>
                            <span class="lang-en">{{ $profile?->rankLabelEn() }}</span>
                        </li>
                        <li><strong><span class="lang-hi">ईमेल</span><span class="lang-en">Email</span>:</strong> {{ $user->email }}</li>
                        <li><strong><span class="lang-hi">मोबाइल</span><span class="lang-en">Mobile</span>:</strong> {{ $user->mobile ?: '—' }}</li>
                        <li><strong><span class="lang-hi">पेशा</span><span class="lang-en">Occupation</span>:</strong> {{ $profile?->occupation ?: '—' }}</li>
                        <li><strong><span class="lang-hi">पता</span><span class="lang-en">Address</span>:</strong> {{ $profile?->address ?: '—' }}</li>
                        <li><strong><span class="lang-hi">शहर</span><span class="lang-en">City</span>:</strong> {{ $profile?->city ?: '—' }}</li>
                        <li><strong><span class="lang-hi">जिला</span><span class="lang-en">District</span>:</strong> {{ $profile?->district ?: '—' }}</li>
                        <li><strong><span class="lang-hi">राज्य</span><span class="lang-en">State</span>:</strong> {{ $profile?->state ?: '—' }}</li>
                        <li><strong><span class="lang-hi">सदस्यता भुगतान</span><span class="lang-en">Membership paid</span>:</strong>
                            @if ($user->hasPaidMembership())
                                <span class="lang-hi">हाँ</span><span class="lang-en">Yes</span>
                            @else
                                <span class="lang-hi">अभी नहीं</span><span class="lang-en">Not yet</span>
                            @endif
                        </li>
                    </ul>
                </article>
            </div>
        </div>

        <section class="panel id-issue-panel">
            <h2><span class="lang-hi">आईडी कार्ड</span><span class="lang-en">ID card</span></h2>
            <p class="muted">
                <span class="lang-hi">फोटो सेव के बाद आईडी जनरेट करें। स्पेशल रैंक एडमिन पैनल से लगती है।</span>
                <span class="lang-en">Generate ID after saving photo. Special ranks are assigned from admin panel.</span>
            </p>

            @if (session('id_card_ok'))
                <p class="form-ok">
                    <span class="lang-hi">आईडी कार्ड तैयार है।</span>
                    <span class="lang-en">ID card is ready.</span>
                </p>
            @endif
            @if (session('id_card_error'))
                <p class="form-error">{{ session('id_card_error') }}</p>
            @endif

            <div class="id-issue-actions">
                <form method="POST" action="{{ url('/profile/id-card/whatsapp') }}">
                    @csrf
                    <button class="btn btn-green" type="submit" @if (! $hasPhoto) disabled @endif>
                        <span class="lang-hi">आईडी जनरेट + WhatsApp</span>
                        <span class="lang-en">Generate ID + WhatsApp</span>
                    </button>
                </form>
                @if ($hasCard)
                    <a class="btn btn-blue" href="{{ url('/member') }}">
                        <span class="lang-hi">कार्ड देखें / डाउनलोड</span>
                        <span class="lang-en">View / download card</span>
                    </a>
                @endif
                @if (session('whatsapp_link'))
                    <a class="btn btn-line" href="{{ session('whatsapp_link') }}" target="_blank" rel="noopener">
                        <span class="lang-hi">WhatsApp खोलें</span>
                        <span class="lang-en">Open WhatsApp</span>
                    </a>
                @endif
            </div>
        </section>

        <div data-edit-panel @unless ($showFormOpen) hidden @endunless>
            <form id="li-edit" class="panel form li-edit" method="POST" action="{{ url('/profile') }}" enctype="multipart/form-data">
                @csrf
                <div class="li-edit-head">
                    <h2><span class="lang-hi">प्रोफाइल संपादन</span><span class="lang-en">Edit profile</span></h2>
                    <button class="btn btn-line" type="button" data-edit-close><span class="lang-hi">बंद करें</span><span class="lang-en">Close</span></button>
                </div>

                <label class="field photo-pick">
                    <span class="lang-hi">प्रोफाइल फोटो चुनें</span><span class="lang-en">Choose profile photo</span>
                    <input type="file" name="photo" accept="image/*" data-photo-input>
                    <div class="photo-pick-preview">
                        @if ($photo)
                            <img src="{{ $photo }}" alt="" data-photo-preview>
                        @else
                            <img src="" alt="" data-photo-preview hidden>
                            <span class="muted" data-photo-empty><span class="lang-hi">अभी फोटो नहीं</span><span class="lang-en">No photo yet</span></span>
                        @endif
                    </div>
                </label>

                <label class="field"><span class="lang-hi">नाम</span><span class="lang-en">Name</span>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="80">
                </label>
                <label class="field"><span class="lang-hi">हेडलाइन</span><span class="lang-en">Headline</span>
                    <input type="text" name="headline" value="{{ old('headline', $profile->headline ?? '') }}" maxlength="160">
                </label>
                <label class="field"><span class="lang-hi">परिचय</span><span class="lang-en">About</span>
                    <textarea name="about" rows="4" maxlength="2000">{{ old('about', $profile->about ?? '') }}</textarea>
                </label>
                <label class="field"><span class="lang-hi">पेशा</span><span class="lang-en">Occupation</span>
                    <input type="text" name="occupation" value="{{ old('occupation', $profile->occupation ?? '') }}" maxlength="120">
                </label>
                <label class="field"><span class="lang-hi">पता</span><span class="lang-en">Address</span>
                    <input type="text" name="address" value="{{ old('address', $profile->address ?? '') }}" maxlength="255">
                </label>
                <div class="split">
                    <label class="field"><span class="lang-hi">शहर</span><span class="lang-en">City</span>
                        <input type="text" name="city" value="{{ old('city', $profile->city ?? '') }}" maxlength="80">
                    </label>
                    <label class="field"><span class="lang-hi">जिला</span><span class="lang-en">District</span>
                        <input type="text" name="district" value="{{ old('district', $profile->district ?? '') }}" maxlength="80">
                    </label>
                    <label class="field"><span class="lang-hi">राज्य</span><span class="lang-en">State</span>
                        <input type="text" name="state" value="{{ old('state', $profile->state ?? 'मध्य प्रदेश') }}" maxlength="80">
                    </label>
                </div>
                <button class="btn btn-blue" type="submit"><span class="lang-hi">सेव करें</span><span class="lang-en">Save</span></button>
                @if (session('profile_ok'))
                    <p class="form-ok"><span class="lang-hi">प्रोफाइल सेव हो गई।</span><span class="lang-en">Profile saved.</span></p>
                @endif
            </form>
        </div>
    </section>
@endsection
