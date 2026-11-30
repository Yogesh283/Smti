@extends('layouts.website')

@section('title', 'दान करें')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">दान / Donate</span><span class="lang-en">Donate</span></h1>
        <p class="muted"><span class="lang-hi">केवल Running प्रोजेक्ट के लिए दान खुला है। सदस्यता या रजिस्ट्रेशन की जरूरत नहीं।</span><span class="lang-en">Donate only to Running projects. No membership or registration needed.</span></p>
    </div>

    <div class="panel stack" style="max-width: 860px;" id="money-donate">
        <h2><span class="lang-hi">Running प्रोजेक्ट</span><span class="lang-en">Running projects</span></h2>
        @forelse ($projects as $project)
            <article class="project-card" style="margin-bottom:12px;">
                <div class="project-top">
                    <span class="num" style="background:{{ $project->color }}">{{ $project->sort_order }}</span>
                    <div>
                        <h3 class="lang-hi">{{ $project->title_hi }}</h3>
                        <h3 class="lang-en">{{ $project->title_en }}</h3>
                        <p class="lead"><span class="badge">{{ $project->statusLabelHi() }}</span></p>
                    </div>
                </div>
                <p class="lang-hi">{{ $project->summary_hi }}</p>
                <p class="lang-en">{{ $project->summary_en }}</p>
                <div class="card-actions">
                    <a class="btn btn-line" href="{{ url('/projects/'.$project->slug) }}"><span class="lang-hi">विवरण</span><span class="lang-en">Details</span></a>
                    <a class="btn btn-red" href="{{ url('/payment?project='.$project->slug.'&amount=501') }}"><span class="lang-hi">सहयोग करें</span><span class="lang-en">Donate Now</span></a>
                </div>
            </article>
        @empty
            <p class="muted"><span class="lang-hi">अभी कोई Running प्रोजेक्ट नहीं है।</span><span class="lang-en">No running project right now.</span></p>
        @endforelse
    </div>

    <div class="panel stack" style="max-width: 860px; margin-top: 18px;" id="item-donate">
        <h2><span class="lang-hi">वस्तु / सामग्री दान</span><span class="lang-en">Item / material donation</span></h2>
        <p class="muted"><span class="lang-hi">वस्तु दान को नकद राशि में नहीं जोड़ा जाता। सूची एडमिन तक पहुँचेगी।</span><span class="lang-en">Item donations are not added to cash totals. The list reaches admin.</span></p>
        @if (session('item_offer_ok'))
            <p class="panel form-ok" style="margin:0;"><span class="lang-hi">सूची सेव हो गई। धन्यवाद।</span><span class="lang-en">List saved. Thank you.</span></p>
        @endif
        <form class="form stack" method="POST" action="{{ url('/item-offer') }}">
            @csrf
            <input type="hidden" name="redirect_to" value="{{ url('/donate#item-donate') }}">
            <label class="field"><span class="lang-hi">नाम</span><span class="lang-en">Name</span>
                <input type="text" name="donor_name" required maxlength="120" value="{{ old('donor_name') }}">
            </label>
            <label class="field"><span class="lang-hi">मोबाइल</span><span class="lang-en">Mobile</span>
                <input type="text" name="donor_mobile" required maxlength="15" value="{{ old('donor_mobile') }}">
            </label>
            <label class="field"><span class="lang-hi">क्या-क्या देना चाहते हैं?</span><span class="lang-en">What would you like to give?</span>
                <textarea name="items_text" rows="5" required maxlength="2000">{{ old('items_text') }}</textarea>
            </label>
            <label class="field"><span class="lang-hi">किस काम के लिए? (वैकल्पिक)</span><span class="lang-en">Purpose (optional)</span>
                <input type="text" name="purpose" value="{{ old('purpose', 'ram-mandir') }}" maxlength="120">
            </label>
            <button class="btn btn-blue" type="submit"><span class="lang-hi">वस्तु दान सबमिट</span><span class="lang-en">Submit item donation</span></button>
        </form>
    </div>
@endsection
