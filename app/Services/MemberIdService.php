<?php

namespace App\Services;

use App\Models\MemberProfile;
use App\Models\MemberRank;
use App\Models\User;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MemberIdService
{
    public function ensureUniqueCode(MemberProfile $profile, ?string $rankCode = null): string
    {
        if (filled($profile->member_code)) {
            return $profile->member_code;
        }

        $prefix = $rankCode ?: 'SM';
        if (strtoupper($prefix) === 'MEMBER') {
            $prefix = 'SM';
        }

        return DB::transaction(function () use ($profile, $prefix) {
            do {
                $code = strtoupper($prefix).now()->format('ym').random_int(1000, 9999);
            } while (MemberProfile::where('member_code', $code)->lockForUpdate()->exists());

            $profile->member_code = $code;
            $profile->save();

            return $code;
        });
    }

    public function issueForUser(User $user, array $extra = []): MemberProfile
    {
        return DB::transaction(function () use ($user, $extra) {
            $profile = MemberProfile::query()->where('user_id', $user->id)->lockForUpdate()->first();

            if (! $profile) {
                $profile = new MemberProfile([
                    'user_id' => $user->id,
                    'photo_path' => '',
                    'aadhaar_last4' => '',
                    'rank_id' => MemberRank::query()->where('code', 'MEMBER')->value('id'),
                    'membership_status' => 'pending',
                    'membership_amount' => 100,
                ]);
            }

            foreach ($extra as $key => $value) {
                $profile->{$key} = $value;
            }

            if (! filled($profile->member_code)) {
                $rankCode = optional(MemberRank::find($profile->rank_id))->code ?: 'SM';
                $this->ensureUniqueCode($profile, $rankCode);
            }

            if (! $profile->joined_at) {
                $profile->joined_at = now();
            }

            if (! $profile->kyc_verified_at && filled($profile->photo_path) && Storage::disk('local')->exists($profile->photo_path)) {
                $profile->kyc_verified_at = now();
            }

            if (! array_key_exists('membership_status', $extra)
                && ($profile->membership_status === null || $profile->membership_status === 'pending')
                && $user->hasPaidMembership()) {
                $profile->membership_status = 'active';
            }

            $profile->membership_amount = $profile->membership_amount ?: 100;
            $profile->save();

            return $profile->fresh(['user', 'rank']);
        });
    }

    public function verifyUrl(MemberProfile $profile): string
    {
        return url('/verify-member/'.$profile->member_code);
    }

    public function qrDataUri(MemberProfile $profile, int $size = 180): string
    {
        $builder = new Builder(
            writer: new PngWriter,
            data: $this->verifyUrl($profile),
            size: $size,
            margin: 8,
        );

        return $builder->build()->getDataUri();
    }

    public function photoAbsolutePath(MemberProfile $profile): ?string
    {
        if (! $profile->hasPhoto()) {
            return null;
        }

        return Storage::disk('local')->path($profile->photo_path);
    }

    public function photoDataUri(MemberProfile $profile): ?string
    {
        if (! $profile->hasPhoto()) {
            return null;
        }

        $binary = Storage::disk('local')->get($profile->photo_path);
        $mime = 'image/jpeg';

        return 'data:'.$mime.';base64,'.base64_encode($binary);
    }
}
