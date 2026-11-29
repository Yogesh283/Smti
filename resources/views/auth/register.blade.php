@extends('layouts.website')

@section('title', 'रजिस्टर')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">रजिस्टर</span><span class="lang-en">Register</span></h1>
        <p class="muted"><span class="lang-hi">खाता बनाएँ। अभी OTP बंद है — सीधे रजिस्टर करें। ₹100 सदस्यता इससे अलग है।</span><span class="lang-en">Create an account. OTP is off for now — register directly. The ₹100 membership is separate.</span></p>
    </div>
    <form class="panel form" method="POST" action="{{ url('/register') }}" style="max-width: 520px;">
        @csrf
        <label class="field"><span class="lang-hi">नाम</span><span class="lang-en">Name</span>
            <input type="text" name="name" value="{{ old('name') }}" required maxlength="80" autocomplete="name">
        </label>
        @error('name')
            <p class="form-error"><span class="lang-hi">नाम लिखें।</span><span class="lang-en">Enter your name.</span></p>
        @enderror
        <label class="field"><span class="lang-hi">ईमेल (वैकल्पिक)</span><span class="lang-en">Email (optional)</span>
            <input type="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="email" data-ph-hi="जरूरी नहीं" data-ph-en="Optional">
        </label>
        @error('email')
            <p class="form-error">
                @if ($message === 'email_taken')
                    <span class="lang-hi">यह ईमेल पहले से दर्ज है।</span><span class="lang-en">This email is already registered.</span>
                @else
                    <span class="lang-hi">सही ईमेल लिखें।</span><span class="lang-en">Enter a valid email.</span>
                @endif
            </p>
        @enderror
        <label class="field"><span class="lang-hi">मोबाइल</span><span class="lang-en">Mobile</span>
            <input type="text" name="mobile" value="{{ old('mobile') }}" required inputmode="numeric" pattern="[0-9]{10}" minlength="10" maxlength="10" autocomplete="tel" data-ph-hi="10 अंक" data-ph-en="10 digits">
        </label>
        @error('mobile')
            <p class="form-error">
                @if ($message === 'mobile_taken')
                    <span class="lang-hi">यह मोबाइल पहले से दर्ज है।</span><span class="lang-en">This mobile number is already registered.</span>
                @else
                    <span class="lang-hi">10 अंकों का मोबाइल नंबर लिखें।</span><span class="lang-en">Enter a 10-digit mobile number.</span>
                @endif
            </p>
        @enderror
        <label class="field"><span class="lang-hi">पासवर्ड</span><span class="lang-en">Password</span>
            <input type="password" name="password" required minlength="8" autocomplete="new-password">
        </label>
        @error('password')
            <p class="form-error">
                @if ($message === 'password_mismatch')
                    <span class="lang-hi">दोनों पासवर्ड एक जैसे होने चाहिए।</span><span class="lang-en">Both passwords must match.</span>
                @else
                    <span class="lang-hi">पासवर्ड कम से कम 8 अक्षर का हो।</span><span class="lang-en">Use a password of at least 8 characters.</span>
                @endif
            </p>
        @enderror
        <label class="field"><span class="lang-hi">पासवर्ड फिर लिखें</span><span class="lang-en">Confirm password</span>
            <input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
        </label>
        <button class="btn btn-blue" type="submit"><span class="lang-hi">रजिस्टर</span><span class="lang-en">Register</span></button>
        <p class="auth-switch"><span class="lang-hi">पहले से खाता है?</span><span class="lang-en">Already have an account?</span> <a href="{{ url('/login') }}"><span class="lang-hi">लॉगिन</span><span class="lang-en">Login</span></a></p>
    </form>
@endsection
