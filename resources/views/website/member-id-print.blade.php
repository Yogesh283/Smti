<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $profile->member_code }} — ID Card</title>
    <link rel="stylesheet" href="{{ asset('css/premium-id.css') }}">
    <style>
        body { margin: 0; padding: 24px; background: #eef2ef; font-family: "Noto Sans Devanagari", sans-serif; }
        .print-actions { display: flex; gap: 10px; justify-content: center; margin-bottom: 16px; }
        @media print { .print-actions { display: none !important; } body { background: #fff; padding: 0; } }
    </style>
</head>
<body>
    <div class="print-actions">
        <button onclick="window.print()">Print / Save as PDF</button>
        <a href="{{ url('/member') }}">Back</a>
    </div>
    <x-premium-id-card :profile="$profile" :qr="$qr" :photo="$photo" />
    <script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 400); });</script>
</body>
</html>
