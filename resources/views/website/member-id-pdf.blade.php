<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 10px; }
        body { font-family: DejaVu Sans, sans-serif; margin: 0; color: #1d2a22; }
        .card {
            width: 300px;
            border: 3px solid #d4a017;
            border-radius: 16px;
            overflow: hidden;
            background: #fff8e8;
        }
        .top { background: #0f3d2e; color: #fff8e8; text-align: center; padding: 10px 8px; }
        .org { font-size: 13px; font-weight: bold; margin: 0; }
        .title {
            display: inline-block;
            margin-top: 6px;
            padding: 3px 10px;
            background: #d4a017;
            color: #3b2500;
            border-radius: 999px;
            font-size: 11px;
            font-weight: bold;
        }
        .body { padding: 12px; text-align: center; }
        .photo {
            width: 90px; height: 90px; border-radius: 50%;
            border: 3px solid #d4a017; object-fit: cover;
        }
        .badge {
            display: inline-block; margin-top: 4px; padding: 2px 8px;
            background: #e87820; color: #fff; border-radius: 999px; font-size: 10px; font-weight: bold;
        }
        .name { font-size: 16px; font-weight: bold; margin: 8px 0 6px; color: #0a2a20; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; text-align: left; }
        td { padding: 4px 0; border-bottom: 1px solid #edd9a0; }
        td.label { color: #7a5a20; width: 42%; }
        .qr { margin-top: 8px; }
        .qr img { width: 78px; height: 78px; }
        .foot {
            background: #0a2a20; color: #fff8e8; text-align: center;
            padding: 8px; font-size: 11px; font-weight: bold;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="top">
        <p class="org">Shri Ram Phoolmali Samaj Kalyan Samiti</p>
        <div class="title">Member Identity Card</div>
    </div>
    <div class="body">
        @if ($photo)
            <img class="photo" src="{{ $photo }}" alt="">
        @endif
        <div class="badge">{{ $profile->rankLabelEn() }}</div>
        <div class="name">{{ $profile->user->name }}</div>
        <table>
            <tr><td class="label">Member Code</td><td><strong>{{ $profile->member_code }}</strong></td></tr>
            <tr><td class="label">Mobile</td><td>{{ $profile->user->mobile ?: '—' }}</td></tr>
            <tr><td class="label">Joining Date</td><td>{{ optional($profile->joiningDate())->timezone('Asia/Kolkata')->format('d M Y') ?: '—' }}</td></tr>
            <tr><td class="label">Support</td><td>INR {{ $profile->membership_amount ?: 100 }}</td></tr>
            <tr><td class="label">Status</td><td>{{ $profile->statusLabel() }}</td></tr>
        </table>
        @if ($qr)
            <div class="qr"><img src="{{ $qr }}" alt="QR"></div>
        @endif
    </div>
    <div class="foot">Seva • Samarpaan • Samaj Kalyan</div>
</div>
</body>
</html>
