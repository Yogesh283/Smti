<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $input = $request->validate([
            'mobile' => ['required', 'regex:/^[0-9]{10}$/'],
            'password' => ['required', 'string'],
        ], [
            'mobile.required' => 'login_required',
            'mobile.regex' => 'login_required',
            'password.required' => 'password_required',
        ]);

        $mobile = trim($input['mobile']);

        if (! Auth::attempt(['mobile' => $mobile, 'password' => $input['password']], $request->boolean('remember'))) {
            return back()
                ->withErrors(['mobile' => 'credentials'])
                ->onlyInput('mobile');
        }

        $request->session()->regenerate();

        return $this->afterAuth($request);
    }

    public function sendLoginOtp(Request $request, OtpService $otp)
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'max:255'],
        ], [
            'login.required' => 'login_required',
        ]);

        $login = trim($data['login']);
        $field = preg_match('/^[0-9]{10}$/', $login) ? 'mobile' : 'email';
        $user = User::query()->where($field, $login)->first();

        if (! $user) {
            return response()->json(['message' => 'credentials'], 422);
        }

        $payload = $otp->issue('login', $user->mobile);
        $request->session()->put('login_otp_user', $user->id);

        return response()->json($payload);
    }

    public function loginWithOtp(Request $request, OtpService $otp)
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'otp' => ['required', 'digits:6'],
        ], [
            'login.required' => 'login_required',
            'otp.required' => 'otp_required',
            'otp.digits' => 'otp_wrong',
        ]);

        $login = trim($data['login']);
        $field = preg_match('/^[0-9]{10}$/', $login) ? 'mobile' : 'email';
        $user = User::query()->where($field, $login)->first();

        if (! $user) {
            return back()->withErrors(['login' => 'credentials'])->onlyInput('login');
        }

        $result = $otp->verify('login', $user->mobile, $data['otp']);
        if ($result !== 'ok') {
            return back()->withErrors(['otp' => $result])->onlyInput('login');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $request->session()->forget('login_otp_user');

        return $this->afterAuth($request);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function sendRegisterOtp(Request $request, OtpService $otp)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')],
            'mobile' => ['required', 'regex:/^[0-9]{10}$/', Rule::unique('users', 'mobile')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'name_required',
            'name.max' => 'name_required',
            'email.email' => 'email_invalid',
            'email.max' => 'email_invalid',
            'email.unique' => 'email_taken',
            'mobile.required' => 'mobile_invalid',
            'mobile.regex' => 'mobile_invalid',
            'mobile.unique' => 'mobile_taken',
            'password.required' => 'password_short',
            'password.min' => 'password_short',
            'password.confirmed' => 'password_mismatch',
        ]);

        $request->session()->put('register_draft', [
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'mobile' => $data['mobile'],
            'password' => $data['password'],
        ]);

        $payload = $otp->issue('register', $data['mobile']);

        return response()->json($payload);
    }

    public function register(Request $request, OtpService $otp)
    {
        $rules = [
            'name' => ['required', 'string', 'max:80'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')],
            'mobile' => ['required', 'regex:/^[0-9]{10}$/', Rule::unique('users', 'mobile')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];

        $messages = [
            'name.required' => 'name_required',
            'email.email' => 'email_invalid',
            'email.unique' => 'email_taken',
            'mobile.required' => 'mobile_invalid',
            'mobile.regex' => 'mobile_invalid',
            'mobile.unique' => 'mobile_taken',
            'password.required' => 'password_short',
            'password.min' => 'password_short',
            'password.confirmed' => 'password_mismatch',
            'otp.required' => 'otp_required',
            'otp.digits' => 'otp_wrong',
        ];

        if (config('services.otp.enabled')) {
            $rules['otp'] = ['required', 'digits:6'];
        }

        $data = $request->validate($rules, $messages);

        if (config('services.otp.enabled')) {
            $result = $otp->verify('register', $data['mobile'], $data['otp']);
            if ($result !== 'ok') {
                return back()
                    ->withErrors(['otp' => $result])
                    ->withInput($request->except('password', 'password_confirmation', 'otp'));
            }
        }

        $email = filled($data['email'] ?? null) ? trim($data['email']) : null;

        $user = User::create([
            'name' => $data['name'],
            'email' => $email,
            'mobile' => $data['mobile'],
            'password' => $data['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget('register_draft');

        return redirect('/profile');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function afterAuth(Request $request)
    {
        $next = $request->input('next');
        if (is_string($next) && str_starts_with($next, '/') && ! str_starts_with($next, '//') && ! str_contains($next, '\\')) {
            return redirect($next);
        }

        return redirect()->intended('/profile');
    }
}
