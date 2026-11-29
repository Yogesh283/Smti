@php
    $uiToasts = [];

    $successMap = [
        'profile_ok' => ['hi' => 'प्रोफाइल सेव हो गई।', 'en' => 'Profile saved.'],
        'feedback_ok' => ['hi' => 'फीडबैक भेज दिया गया।', 'en' => 'Feedback submitted.'],
        'feedback_updated' => ['hi' => 'फीडबैक अपडेट हो गया।', 'en' => 'Feedback updated.'],
        'complaint_ok' => ['hi' => 'शिकायत दर्ज हो गई।', 'en' => 'Complaint submitted.'],
        'item_offer_ok' => ['hi' => 'वस्तु दान सूची सेव हो गई।', 'en' => 'Item offer saved.'],
        'id_card_ok' => ['hi' => 'आईडी कार्ड तैयार / भेजने की प्रक्रिया शुरू।', 'en' => 'ID card ready / send started.'],
    ];

    foreach ($successMap as $key => $msg) {
        if (session()->has($key)) {
            $uiToasts[] = ['type' => 'success', 'hi' => $msg['hi'], 'en' => $msg['en']];
        }
    }

    if (session('id_card_error')) {
        $uiToasts[] = [
            'type' => 'error',
            'hi' => (string) session('id_card_error'),
            'en' => (string) session('id_card_error'),
        ];
    }

    if (session('feedback_exists')) {
        $uiToasts[] = [
            'type' => 'error',
            'hi' => 'आप पहले फीडबैक दे चुके हैं — केवल एडिट कर सकते हैं।',
            'en' => 'You already submitted feedback — you can only edit it.',
        ];
    }

    if (session('ui_error')) {
        $uiToasts[] = [
            'type' => 'error',
            'hi' => (string) session('ui_error'),
            'en' => (string) session('ui_error'),
        ];
    }

    if (isset($errors) && $errors->any()) {
        $uiToasts[] = [
            'type' => 'error',
            'hi' => $errors->first(),
            'en' => $errors->first(),
        ];
    }
@endphp

<div id="samaj-page-loader" class="samaj-page-loader" hidden aria-hidden="true">
    <div class="samaj-page-loader-card" role="status" aria-live="polite">
        <div class="samaj-spinner" aria-hidden="true"></div>
        <p class="samaj-page-loader-text">
            <span class="lang-hi">लोड हो रहा है…</span>
            <span class="lang-en">Loading…</span>
        </p>
    </div>
</div>

<div id="samaj-toast-root" class="samaj-toast-root" aria-live="polite" aria-relevant="additions"></div>

<script>
    window.samajFlashToasts = @json($uiToasts);
</script>
