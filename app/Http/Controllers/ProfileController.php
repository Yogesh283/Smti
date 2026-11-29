<?php

namespace App\Http\Controllers;

use App\Models\MemberProfile;
use App\Models\MemberRank;
use App\Services\WhatsAppReceiptService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        return view('website.profile', [
            'profile' => auth()->user()->memberProfile()->with('rank')->first(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'headline' => ['nullable', 'string', 'max:160'],
            'about' => ['nullable', 'string', 'max:2000'],
            'occupation' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:80'],
            'district' => ['nullable', 'string', 'max:80'],
            'state' => ['nullable', 'string', 'max:80'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $user = $request->user();
        $user->name = trim($data['name']);
        $user->save();

        $profile = $user->memberProfile;
        if (! $profile) {
            $defaultRankId = MemberRank::query()->where('code', 'MEMBER')->value('id');
            $profile = new MemberProfile([
                'user_id' => $user->id,
                'member_code' => $this->memberCode(),
                'rank_id' => $defaultRankId,
                'photo_path' => '',
                'aadhaar_last4' => '',
            ]);
        }

        $profile->headline = $data['headline'] ?? null;
        $profile->about = $data['about'] ?? null;
        $profile->occupation = $data['occupation'] ?? null;
        $profile->address = $data['address'] ?? null;
        $profile->city = $data['city'] ?? null;
        $profile->district = $data['district'] ?? null;
        $profile->state = $data['state'] ?? null;

        if ($request->hasFile('photo')) {
            $path = 'profile/'.$user->id.'.jpg';
            Storage::disk('local')->put($path, file_get_contents($request->file('photo')->getRealPath()));
            $profile->photo_path = $path;
            if (! $profile->kyc_verified_at) {
                $profile->kyc_verified_at = now();
            }
        }

        if ($profile->hasPhoto() && ! filled($profile->member_code)) {
            $profile->member_code = $this->memberCode();
        }

        if (! $profile->joined_at) {
            $profile->joined_at = now();
        }

        $profile->membership_amount = $profile->membership_amount ?: 100;

        if (! filled($profile->membership_status)) {
            $profile->membership_status = $user->hasPaidMembership() ? 'active' : 'pending';
        }

        $profile->save();

        return redirect('/profile')->with('profile_ok', true);
    }

    public function photo()
    {
        $profile = auth()->user()->memberProfile;
        abort_unless($profile && $profile->photo_path && Storage::disk('local')->exists($profile->photo_path), 404);

        return response()->file(Storage::disk('local')->path($profile->photo_path), [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    public function issueIdCardWhatsApp(Request $request)
    {
        $user = $request->user();
        $profile = $user->memberProfile;

        if (! $profile || ! $profile->hasPhoto()) {
            return redirect('/profile')
                ->with('id_card_error', 'पहले प्रोफाइल फोटो सेव करें। / Save a profile photo first.');
        }

        if (! filled($user->mobile)) {
            return redirect('/profile')
                ->with('id_card_error', 'WhatsApp के लिए मोबाइल नंबर रजिस्टर में होना चाहिए। / Mobile number required for WhatsApp.');
        }

        if (! filled($profile->member_code)) {
            $profile->member_code = $this->memberCode();
        }

        if (! $profile->kyc_verified_at) {
            $profile->kyc_verified_at = now();
        }

        if (! $profile->joined_at) {
            $profile->joined_at = now();
        }

        $profile->membership_amount = $profile->membership_amount ?: 100;

        if (! filled($profile->membership_status)) {
            $profile->membership_status = $user->hasPaidMembership() ? 'active' : 'pending';
        }

        $profile->save();

        $whatsapp = app(WhatsAppReceiptService::class)->sendIdCard($user, $profile->member_code);

        return redirect('/profile')
            ->with('id_card_ok', true)
            ->with('whatsapp_status', $whatsapp['status'] ?? null)
            ->with('whatsapp_link', $whatsapp['wa_me'] ?? null);
    }

    public function sendOtp(Request $request)
    {
        $data = $request->validate([
            'aadhaar' => ['required', 'digits:12'],
        ]);

        if (! $this->aadhaarChecksumOk($data['aadhaar'])) {
            return response()->json(['message' => 'aadhaar_invalid'], 422);
        }

        $otp = (string) random_int(100000, 999999);
        $request->session()->put('kyc', [
            'hash' => Hash::make($otp),
            'last4' => substr($data['aadhaar'], -4),
            'expires' => now()->addMinutes(5)->timestamp,
            'tries' => 0,
        ]);

        $payload = ['message' => 'otp_ready', 'last4' => substr($data['aadhaar'], -4)];
        if (config('app.env') === 'local') {
            $payload['local_otp'] = $otp;
        }

        return response()->json($payload);
    }

    public function verify(Request $request)
    {
        $data = $request->validate([
            'otp' => ['required', 'digits:6'],
            'photo' => ['required', 'image', 'max:4096'],
        ]);

        $kyc = $request->session()->get('kyc');
        if (! is_array($kyc) || ($kyc['expires'] ?? 0) < now()->timestamp) {
            return response()->json(['message' => 'otp_expired'], 422);
        }
        if (($kyc['tries'] ?? 0) >= 5) {
            $request->session()->forget('kyc');

            return response()->json(['message' => 'otp_locked'], 422);
        }
        if (! Hash::check($data['otp'], $kyc['hash'])) {
            $kyc['tries']++;
            $request->session()->put('kyc', $kyc);

            return response()->json(['message' => 'otp_wrong'], 422);
        }

        $user = $request->user();
        $path = 'kyc/'.$user->id.'.jpg';
        Storage::disk('local')->put($path, file_get_contents($data['photo']->getRealPath()));

        $profile = $user->memberProfile;
        if (! $profile) {
            $profile = new MemberProfile(['user_id' => $user->id]);
            $profile->member_code = $this->memberCode();
        }
        $profile->photo_path = $path;
        $profile->aadhaar_last4 = $kyc['last4'];
        $profile->kyc_verified_at = now();
        $profile->save();

        $request->session()->forget('kyc');

        return response()->json([
            'message' => 'verified',
            'member_code' => $profile->member_code,
            'redirect' => url('/member'),
        ]);
    }

    private function memberCode(): string
    {
        do {
            $code = 'SM'.now()->format('ym').random_int(1000, 9999);
        } while (MemberProfile::where('member_code', $code)->exists());

        return $code;
    }

    private function aadhaarChecksumOk(string $number): bool
    {
        if (! preg_match('/^[2-9][0-9]{11}$/', $number)) {
            return false;
        }

        $d = [
            [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
            [1, 2, 3, 4, 0, 6, 7, 8, 9, 5],
            [2, 3, 4, 0, 1, 7, 8, 9, 5, 6],
            [3, 4, 0, 1, 2, 8, 9, 5, 6, 7],
            [4, 0, 1, 2, 3, 9, 5, 6, 7, 8],
            [5, 9, 8, 7, 6, 0, 4, 3, 2, 1],
            [6, 5, 9, 8, 7, 1, 0, 4, 3, 2],
            [7, 6, 5, 9, 8, 2, 1, 0, 4, 3],
            [8, 7, 6, 5, 9, 3, 2, 1, 0, 4],
            [9, 8, 7, 6, 5, 4, 3, 2, 1, 0],
        ];
        $p = [
            [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
            [1, 5, 7, 6, 2, 8, 3, 0, 9, 4],
            [5, 8, 0, 3, 7, 9, 6, 1, 4, 2],
            [8, 9, 1, 6, 0, 4, 3, 5, 2, 7],
            [9, 4, 5, 3, 1, 2, 6, 8, 7, 0],
            [4, 2, 8, 6, 5, 7, 3, 9, 0, 1],
            [2, 7, 9, 3, 8, 0, 6, 4, 1, 5],
            [7, 0, 4, 6, 9, 1, 3, 2, 5, 8],
        ];
        $c = 0;
        $digits = array_reverse(str_split($number));
        foreach ($digits as $i => $digit) {
            $c = $d[$c][$p[$i % 8][(int) $digit]];
        }

        return $c === 0;
    }
}
