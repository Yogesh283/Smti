@extends('layouts.website')

@section('title', 'हमारे 9 प्रोजेक्ट')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">हमारे 9 सामाजिक प्रोजेक्ट</span><span class="lang-en">Our 9 community projects</span></h1>
        <p class="muted"><span class="lang-hi">हर कार्ड पर विवरण और सहयोग का बटन है। सहयोग दान वाली स्क्रीन खोलता है।</span><span class="lang-en">Each card has details and a contribute button. Contribute opens the donation screen.</span></p>
    </div>
    @include('partials.projects', ['style' => 'cards'])
@endsection
