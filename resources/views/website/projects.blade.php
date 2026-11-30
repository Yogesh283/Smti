@extends('layouts.website')

@section('title', 'प्रोजेक्ट')

@section('content')
    <div class="page-hero">
        <h1><span class="lang-hi">हमारे 10 प्रोजेक्ट</span><span class="lang-en">Our 10 projects</span></h1>
        <p class="muted"><span class="lang-hi">स्थिति: Running / Upcoming / Preparation — एडमिन नियंत्रित।</span><span class="lang-en">Status: Running / Upcoming / Preparation — admin controlled.</span></p>
    </div>
    @include('partials.projects', ['projects' => $projects, 'style' => 'cards'])
@endsection
