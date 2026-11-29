@extends('layouts.website')

@section('title', 'संपर्क')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">संपर्क</span><span class="lang-en">Contact</span></h1>
        <p class="muted"><span class="lang-hi">संदेश इस पेज पर ही दिखेगा। वह अभी सर्वर पर सेव नहीं होगा।</span><span class="lang-en">The message stays on this page. It is not saved on the server yet.</span></p>
    </div>
    <form class="panel form" data-contact style="max-width: 640px;">
        <label class="field"><span class="lang-hi">नाम</span><span class="lang-en">Name</span>
            <input name="name" required maxlength="80" autocomplete="name">
        </label>
        <label class="field"><span class="lang-hi">मोबाइल</span><span class="lang-en">Mobile</span>
            <input name="phone" required inputmode="numeric" pattern="[0-9]{10}" maxlength="10" data-ph-hi="10 अंक" data-ph-en="10 digits">
        </label>
        <label class="field"><span class="lang-hi">संदेश</span><span class="lang-en">Message</span>
            <textarea name="message" rows="4" required maxlength="500"></textarea>
        </label>
        <button class="btn btn-red" type="submit"><span class="lang-hi">भेजें</span><span class="lang-en">Send</span></button>
        <p class="form-ok" data-contact-ok hidden><span class="lang-hi">धन्यवाद। संदेश इस स्क्रीन पर ले लिया गया है, पर वह अभी सेव नहीं हुआ।</span><span class="lang-en">Thank you. The message was taken on this screen, but it has not been saved.</span></p>
    </form>
@endsection
