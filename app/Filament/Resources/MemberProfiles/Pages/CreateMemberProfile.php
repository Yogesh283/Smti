<?php

namespace App\Filament\Resources\MemberProfiles\Pages;

use App\Filament\Resources\MemberProfiles\MemberProfileResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMemberProfile extends CreateRecord
{
    protected static string $resource = MemberProfileResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['admin_issued'] = true;
        $data['issued_by'] = auth()->id();
        $data['photo_path'] = $data['photo_path'] ?? '';
        $data['aadhaar_last4'] = $data['aadhaar_last4'] ?? '';
        $data['kyc_verified_at'] = $data['kyc_verified_at'] ?? now();
        $data['membership_status'] = $data['membership_status'] ?? 'pending';
        $data['membership_amount'] = $data['membership_amount'] ?? 100;
        $data['joined_at'] = $data['joined_at'] ?? now();

        return $data;
    }
}
