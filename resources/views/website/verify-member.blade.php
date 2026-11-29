<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        @if ($valid)
            {{ $profile->user->name }} · {{ $profile->member_code }}
        @else
            Member Verification
        @endif
    </title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold: #d4a017;
            --green: #0f3d2e;
            --cream: #fff8e8;
            --maroon: #7a1f1f;
            --saffron: #e87820;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: "Noto Sans Devanagari", sans-serif;
            background: linear-gradient(160deg, #0f3d2e, #1a5c40 45%, #3a1c0a);
            color: #1d2a22;
            padding: 18px;
        }
        .card {
            width: min(100%, 420px);
            background: var(--cream);
            border: 3px solid var(--gold);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(0,0,0,.28);
        }
        .head {
            background: linear-gradient(90deg, #0a2a20, var(--green));
            color: var(--cream);
            text-align: center;
            padding: 14px 16px;
        }
        .head .label {
            margin: 0;
            font-size: .78rem;
            opacity: .9;
            font-weight: 700;
        }
        .head h1 {
            margin: 4px 0 0;
            font-size: 1.05rem;
            line-height: 1.35;
        }
        .body { padding: 20px 18px 18px; text-align: center; }
        .photo {
            width: 118px;
            height: 118px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--gold);
            background: #efe4cb;
            display: block;
            margin: 0 auto 8px;
            box-shadow: 0 8px 18px rgba(90,50,0,.2);
        }
        .photo-fallback {
            display: grid;
            place-items: center;
            font-size: 2.4rem;
            font-weight: 800;
            color: var(--green);
        }
        .badge {
            display: inline-block;
            margin-bottom: 10px;
            padding: 4px 12px;
            border-radius: 999px;
            background: var(--saffron);
            color: #fff;
            font-size: .78rem;
            font-weight: 800;
        }
        .name {
            margin: 0 0 4px;
            font-size: 1.35rem;
            font-weight: 800;
            color: #0a2a20;
            word-break: break-word;
        }
        .code-pill {
            display: inline-block;
            margin: 0 0 14px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #fff;
            border: 1px solid rgba(212,160,23,.45);
            color: #5a3200;
            font-weight: 800;
            letter-spacing: .03em;
            font-size: .95rem;
        }
        .rows {
            text-align: left;
            display: grid;
            gap: 8px;
        }
        .row {
            display: grid;
            grid-template-columns: 110px 1fr;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 12px;
            background: rgba(255,255,255,.78);
            border: 1px solid rgba(212,160,23,.28);
        }
        .row span {
            color: #7a5a20;
            font-weight: 700;
            font-size: .78rem;
        }
        .row strong {
            font-size: .95rem;
            word-break: break-word;
        }
        .status {
            display: inline-block;
            margin-top: 14px;
            padding: 7px 14px;
            border-radius: 999px;
            font-weight: 800;
        }
        .active { background: #e8f8ee; color: #15803d; }
        .pending { background: #fff7e6; color: #b45309; }
        .expired, .invalid { background: #fdeceb; color: #b91c1c; }
        .note {
            margin: 12px 0 0;
            color: #7a5a20;
            font-size: .88rem;
            line-height: 1.4;
        }
        .bad {
            color: #b91c1c;
            font-weight: 800;
            margin: 8px 0 0;
        }
        .foot {
            background: #0a2a20;
            color: var(--cream);
            text-align: center;
            padding: 12px;
            font-weight: 700;
            font-size: .9rem;
        }
        .foot small {
            display: block;
            margin-top: 4px;
            opacity: .85;
            font-size: .72rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="head">
            <p class="label">Member Identity Verification</p>
            <h1>श्रीराम फुलमाली समाज कल्याण समिति</h1>
        </div>

        <div class="body">
            @if (! $valid)
                <p class="bad">अमान्य सदस्य कोड / Invalid member ID</p>
                <span class="status invalid">Not found</span>
                <p class="note">QR / member code check करें। गलत कोड पर प्रोफाइल नहीं खुलती।</p>
            @else
                @if ($photo)
                    <img class="photo" src="{{ $photo }}" alt="{{ $profile->user->name }}">
                @elseif ($profile->hasPhoto())
                    <img class="photo" src="{{ url('/verify-member/'.$profile->member_code.'/photo') }}" alt="{{ $profile->user->name }}">
                @else
                    <div class="photo photo-fallback">{{ mb_substr($profile->user->name, 0, 1) }}</div>
                @endif

                <div class="badge">{{ $profile->rankLabelHi() }} · {{ $profile->rankLabelEn() }}</div>
                <p class="name">{{ $profile->user->name }}</p>
                <div class="code-pill">ID: {{ $profile->member_code }}</div>

                <div class="rows">
                    <div class="row">
                        <span>Member Code</span>
                        <strong>{{ $profile->member_code }}</strong>
                    </div>
                    <div class="row">
                        <span>Mobile</span>
                        <strong>{{ $profile->user->mobile ?: '—' }}</strong>
                    </div>
                    <div class="row">
                        <span>Joining Date</span>
                        <strong>{{ optional($profile->joiningDate())->timezone('Asia/Kolkata')->format('d M Y') ?: '—' }}</strong>
                    </div>
                    <div class="row">
                        <span>Support</span>
                        <strong>₹ {{ $profile->membership_amount ?: 100 }}</strong>
                    </div>
                    @if ($profile->city || $profile->district || $profile->state)
                        <div class="row">
                            <span>Location</span>
                            <strong>{{ $profile->locationLine() ?: '—' }}</strong>
                        </div>
                    @endif
                </div>

                <span class="status {{ $profile->membership_status ?: 'pending' }}">
                    {{ $profile->statusLabel() }} / {{ $profile->statusLabelHi() }}
                </span>

                @if ($profile->isActive())
                    <p class="note">✓ यह आधिकारिक सदस्य प्रोफाइल सत्यापित है।</p>
                @else
                    <p class="note">यह सदस्यता अभी सक्रिय नहीं है ({{ $profile->statusLabelHi() }})।</p>
                @endif
            @endif
        </div>

        <div class="foot">
            सेवा • समर्पण • समाज कल्याण
            <small>पंजी.क्र. 01/02/03/35021/19 · आष्टा, सीहोर (म.प्र.)</small>
        </div>
    </div>
</body>
</html>
