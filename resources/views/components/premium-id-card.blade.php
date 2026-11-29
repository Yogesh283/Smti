@props([
    'profile',
    'qr' => null,
    'photo' => null,
    'compact' => false,
])

@php
    $user = $profile->user;
    $joined = $profile->joiningDate();
    $status = $profile->membership_status ?: 'pending';
@endphp

<article {{ $attributes->class(['premium-id', $compact ? 'is-compact' : '']) }}>
    <div class="premium-id-inner">
        <header class="premium-id-top">
            <img class="premium-id-ornament" src="{{ asset('images/id-card/ram.svg') }}" alt="">
            <div class="premium-id-brand">
                <p class="premium-id-org">श्रीराम फुलमाली समाज कल्याण समिति</p>
                <p class="premium-id-org-en">Shri Ram Phoolmali Samaj Kalyan Samiti</p>
                <h1 class="premium-id-title">Member Identity Card</h1>
            </div>
            <img class="premium-id-ornament" src="{{ asset('images/id-card/mandir.svg') }}" alt="">
        </header>

        <div class="premium-id-body">
            <div class="premium-id-side">
                <div class="premium-id-photo-wrap">
                    @if ($photo)
                        <img class="premium-id-photo" src="{{ $photo }}" alt="{{ $user->name }}">
                    @elseif ($profile->photoUrl())
                        <img class="premium-id-photo" src="{{ $profile->photoUrl() }}" alt="{{ $user->name }}">
                    @else
                        <div class="premium-id-photo premium-id-photo-fallback">{{ mb_substr($user->name, 0, 1) }}</div>
                    @endif
                    <span class="premium-id-badge">{{ $profile->rankLabelHi() }}</span>
                </div>

                <div class="premium-id-qr">
                    @if ($qr)
                        <img src="{{ $qr }}" alt="QR verification" width="96" height="96">
                    @endif
                    <small>Scan to verify</small>
                </div>
            </div>

            <div class="premium-id-info">
                <p class="premium-id-name">{{ $user->name }}</p>
                <ul class="premium-id-list">
                    <li>
                        <span>Member Code</span>
                        <strong>{{ $profile->member_code }}</strong>
                    </li>
                    <li>
                        <span>Mobile</span>
                        <strong>{{ $user->mobile ?: '—' }}</strong>
                    </li>
                    <li>
                        <span>Joining Date</span>
                        <strong>{{ $joined?->timezone('Asia/Kolkata')->format('d M Y') ?: '—' }}</strong>
                    </li>
                    <li>
                        <span>Support</span>
                        <strong>₹ {{ $profile->membership_amount ?: 100 }}</strong>
                    </li>
                    <li>
                        <span>Status</span>
                        <strong class="premium-id-status is-{{ $status }}">{{ $profile->statusLabel() }} / {{ $profile->statusLabelHi() }}</strong>
                    </li>
                </ul>
            </div>
        </div>

        <footer class="premium-id-foot">
            <p>सेवा • समर्पण • समाज कल्याण</p>
            <p class="premium-id-reg">पंजी.क्र. 01/02/03/35021/19 · आष्टा, सीहोर (म.प्र.)</p>
        </footer>
    </div>
</article>
