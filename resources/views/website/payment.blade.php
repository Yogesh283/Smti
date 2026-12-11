@extends('layouts.website')

@section('title', 'भुगतान')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">दान जमा करें</span><span class="lang-en">Submit donation</span></h1>
        <p class="muted"><span class="lang-hi">QR से भुगतान करें, अपनी जानकारी भरें, फोटो अपलोड करें और UTR डालें। एडमिन अप्रूव के बाद आधिकारिक रसीद (201 से) जारी होगी।</span><span class="lang-en">Pay via QR, fill your details, upload photo and UTR. Official receipt (from 201) is issued after admin approval.</span></p>
    </div>

    <form class="panel stack deposit-panel" style="max-width: 720px;" method="POST" action="{{ url('/payments/confirm') }}" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="project" value="{{ $project->slug }}">
        <input type="hidden" name="method" value="upi">

        <p class="summary">
            <strong class="lang-hi">{{ $project->title_hi }}</strong>
            <strong class="lang-en">{{ $project->title_en }}</strong>
            · Running
        </p>

        <div class="deposit-qr-box">
            <img class="deposit-qr" src="{{ $deposit->qrUrl() }}" alt="UPI QR">
            <div class="deposit-qr-meta">
                @if ($deposit->account_name)
                    <p><strong>{{ $deposit->account_name }}</strong></p>
                @endif
                @if ($deposit->upi_id)
                    <p>UPI ID: <code>{{ $deposit->upi_id }}</code></p>
                @endif
            </div>
        </div>

        <label class="field"><span class="lang-hi">पूरा नाम</span><span class="lang-en">Full name</span>
            <input name="donor_name" required maxlength="120" value="{{ old('donor_name') }}">
        </label>
        @error('donor_name')<p class="form-error">{{ $message }}</p>@enderror

        <label class="field"><span class="lang-hi">मोबाइल</span><span class="lang-en">Mobile</span>
            <input name="donor_mobile" required maxlength="15" inputmode="tel" value="{{ old('donor_mobile') }}">
        </label>
        @error('donor_mobile')<p class="form-error">{{ $message }}</p>@enderror

        <label class="field"><span class="lang-hi">पूरा पता</span><span class="lang-en">Full address</span>
            <textarea name="donor_address" rows="3" maxlength="250">{{ old('donor_address') }}</textarea>
        </label>
        @error('donor_address')<p class="form-error">{{ $message }}</p>@enderror

        @if ($errors->any())
            <p class="form-error">{{ $errors->first() }}</p>
        @endif

        <label class="field"><span class="lang-hi">दानदाता फोटो (वैकल्पिक)</span><span class="lang-en">Donor photo (optional)</span>
            <input type="file" name="donor_photo" accept="image/*">
        </label>
        @error('donor_photo')<p class="form-error">{{ $message }}</p>@enderror

        <label class="field"><span class="lang-hi">दान राशि (₹) — सिर्फ वस्तु हो तो 0</span><span class="lang-en">Amount (₹) — 0 if only items</span>
            <input name="amount" inputmode="numeric" value="{{ old('amount', request('amount') ?: '501') }}">
        </label>
        <label class="field"><span class="lang-hi">दान की वस्तु (सीमेंट, ईंट, या कुछ भी)</span><span class="lang-en">Donated items (cement, bricks, or anything)</span>
            <input name="donated_items" maxlength="255" list="donate-item-hints" value="{{ old('donated_items') }}" placeholder="उदा.: सीमेंट 5 बोरी, ईंट 200">
            <datalist id="donate-item-hints">
                <option value="सीमेंट">
                <option value="ईंट">
                <option value="रेत">
                <option value="सरिया">
                <option value="सीमेंट और ईंट">
            </datalist>
        </label>
        @error('amount')<p class="form-error">{{ $message }}</p>@enderror

        <label class="field"><span class="lang-hi">UTR / Transaction ID</span><span class="lang-en">UTR / Transaction ID</span>
            <input name="utr" required minlength="6" maxlength="64" value="{{ old('utr') }}" placeholder="उदा. 123456789012">
        </label>
        @error('utr')<p class="form-error">{{ $message }}</p>@enderror

        <label class="check-row"><input type="checkbox" name="show_mobile_public" value="1" @checked(old('show_mobile_public'))> <span class="lang-hi">मोबाइल नंबर सार्वजनिक सूची में दिखाएँ</span><span class="lang-en">Show mobile on public donor list</span></label>
        <input type="hidden" name="show_photo_public" value="1">

        <button class="btn btn-green btn-block" type="submit">
            <span class="lang-hi">UTR जमा करें — अप्रूवल के लिए</span>
            <span class="lang-en">Submit UTR for approval</span>
        </button>
        <a class="btn btn-line btn-block" href="{{ url('/my-receipts') }}"><span class="lang-hi">मेरी रसीदें देखें</span><span class="lang-en">View my receipts</span></a>
    </form>
@endsection
