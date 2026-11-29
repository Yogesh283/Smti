<?php

namespace App\Http\Controllers;

use App\Models\MemberProfile;
use App\Services\MemberIdService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class MemberCardController extends Controller
{
    public function __construct(private MemberIdService $ids) {}

    public function show(Request $request)
    {
        $profile = $this->ownedCard($request);
        if (! $profile) {
            return view('website.member-id', ['profile' => null, 'qr' => null, 'photo' => null]);
        }

        return view('website.member-id', [
            'profile' => $profile,
            'qr' => $this->ids->qrDataUri($profile),
            'photo' => $this->ids->photoDataUri($profile),
            'verifyUrl' => $this->ids->verifyUrl($profile),
        ]);
    }

    public function pdf(Request $request)
    {
        $profile = $this->ownedCard($request);
        abort_unless($profile, 404);

        $pdf = Pdf::loadView('website.member-id-pdf', [
            'profile' => $profile,
            'qr' => $this->ids->qrDataUri($profile, 160),
            'photo' => $this->ids->photoDataUri($profile),
            'verifyUrl' => $this->ids->verifyUrl($profile),
        ])->setPaper([0, 0, 340, 540], 'portrait');

        return $pdf->download($profile->member_code.'-id-card.pdf');
    }

    public function print(Request $request)
    {
        $profile = $this->ownedCard($request);
        abort_unless($profile, 404);

        return view('website.member-id-print', [
            'profile' => $profile,
            'qr' => $this->ids->qrDataUri($profile),
            'photo' => $this->ids->photoDataUri($profile),
            'verifyUrl' => $this->ids->verifyUrl($profile),
        ]);
    }

    public function verify(string $code)
    {
        $code = strtoupper(trim($code));

        $profile = MemberProfile::query()
            ->with(['user', 'rank'])
            ->whereRaw('UPPER(member_code) = ?', [$code])
            ->first();

        return view('website.verify-member', [
            'profile' => $profile,
            'valid' => (bool) $profile,
            'photo' => $profile ? $this->ids->photoDataUri($profile) : null,
        ]);
    }

    /** Public photo for QR verification page only (no private fields). */
    public function verifyPhoto(string $code)
    {
        $code = strtoupper(trim($code));

        $profile = MemberProfile::query()
            ->whereRaw('UPPER(member_code) = ?', [$code])
            ->first();

        abort_unless($profile && $profile->hasPhoto(), 404);

        $path = $this->ids->photoAbsolutePath($profile);
        abort_unless($path, 404);

        return response()->file($path, [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function adminPdf(Request $request, MemberProfile $profile)
    {
        abort_unless((bool) $request->user()?->is_admin, 403);

        $profile->loadMissing(['user', 'rank']);
        abort_unless(filled($profile->member_code), 404);

        $pdf = Pdf::loadView('website.member-id-pdf', [
            'profile' => $profile,
            'qr' => $this->ids->qrDataUri($profile, 160),
            'photo' => $this->ids->photoDataUri($profile),
            'verifyUrl' => $this->ids->verifyUrl($profile),
        ])->setPaper([0, 0, 340, 540], 'portrait');

        return $pdf->download($profile->member_code.'-id-card.pdf');
    }

    private function ownedCard(Request $request): ?MemberProfile
    {
        $profile = $request->user()?->memberProfile;

        if (! $profile) {
            return null;
        }

        $profile->loadMissing(['user', 'rank']);

        if (! filled($profile->member_code) || ! $profile->hasPhoto()) {
            return null;
        }

        // Never regenerate code on view/download
        return $profile;
    }
}
