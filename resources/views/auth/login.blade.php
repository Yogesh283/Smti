@extends('layouts.website')

@section('title', 'लॉगिन')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">लॉगिन</span><span class="lang-en">Login</span></h1>
        <p class="muted"><span class="lang-hi">मोबाइल नंबर और पासवर्ड से लॉगिन करें।</span><span class="lang-en">Sign in with mobile number and password.</span></p>
    </div>
    <form class="panel form" method="POST" action="{{ url('/login') }}" style="max-width: 520px;">
        @csrf
        @if (is_string(request('next')) && str_starts_with(request('next'), '/') && ! str_starts_with(request('next'), '//'))
            <input type="hidden" name="next" value="{{ request('next') }}">
        @endif
        <label class="field"><span class="lang-hi">मोबाइल नंबर</span><span class="lang-en">Mobile number</span>
            <input type="text" name="mobile" value="{{ old('mobile') }}" required inputmode="numeric" pattern="[0-9]{10}" minlength="10" maxlength="10" autocomplete="tel" data-ph-hi="10 अंक का मोबाइल" data-ph-en="10-digit mobile">
        </label>
        @error('mobile')
            <p class="form-error">
                @if ($message === 'credentials')
                    <span class="lang-hi">मोबाइल नंबर या पासवर्ड गलत है।</span><span class="lang-en">Mobile number or password is wrong.</span>
                @else
                    <span class="lang-hi">10 अंकों का मोबाइल नंबर लिखें।</span><span class="lang-en">Enter a 10-digit mobile number.</span>
                @endif
            </p>
        @enderror
        <label class="field"><span class="lang-hi">पासवर्ड</span><span class="lang-en">Password</span>
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        @error('password')
            <p class="form-error"><span class="lang-hi">पासवर्ड लिखें।</span><span class="lang-en">Enter your password.</span></p>
        @enderror
        <label class="remember">
            <input type="checkbox" name="remember" value="1">
            <span class="lang-hi">मुझे याद रखें</span><span class="lang-en">Remember me</span>
        </label>
        <button class="btn btn-blue" type="submit"><span class="lang-hi">लॉगिन</span><span class="lang-en">Login</span></button>
        <p class="auth-switch"><span class="lang-hi">खाता नहीं है?</span><span class="lang-en">No account yet?</span> <a href="{{ url('/register') }}"><span class="lang-hi">रजिस्टर करें</span><span class="lang-en">Register</span></a></p>
    </form>
@endsection
