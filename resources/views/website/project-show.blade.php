@extends('layouts.website')

@section('title', $project->title_hi)

@section('content')
    <div class="page-hero">
        <p class="lead"><span class="badge">{{ $project->statusLabelHi() }}</span></p>
        <h1><span class="lang-hi">{{ $project->title_hi }}</span><span class="lang-en">{{ $project->title_en }}</span></h1>
        <p class="muted"><span class="lang-hi">{{ $project->lead_hi }}</span><span class="lang-en">{{ $project->lead_en }}</span></p>
    </div>

    @if ($project->isRunning())
        <div class="panel stack" style="max-width:860px;">
            @if ($project->imageUrl())
                <img src="{{ $project->imageUrl() }}" alt="" style="width:100%;max-height:420px;object-fit:cover;border-radius:12px;">
            @endif
            <h2><span class="lang-hi">उद्देश्य / विवरण</span><span class="lang-en">Purpose / details</span></h2>
            <p class="lang-hi">{{ $project->detail_hi ?: $project->summary_hi }}</p>
            <p class="lang-en">{{ $project->detail_en ?: $project->summary_en }}</p>
            @if ($project->progress_hi || $project->progress_en)
                <h3><span class="lang-hi">प्रगति</span><span class="lang-en">Progress</span></h3>
                <p class="lang-hi">{{ $project->progress_hi }}</p>
                <p class="lang-en">{{ $project->progress_en }}</p>
            @endif
            @if ($project->canDonate())
                <a class="btn btn-gold" href="{{ url('/donate') }}"><span class="lang-hi">सहयोग करें (Donate Now)</span><span class="lang-en">Donate Now</span></a>
            @endif
        </div>
    @else
        <div class="panel">
            <p class="muted"><span class="lang-hi">यह प्रोजेक्ट अभी {{ $project->statusLabelHi() }} है। विवरण और दान बटन Running होने पर खुलेंगे।</span><span class="lang-en">This project is {{ $project->statusLabelHi() }}. Details and donate open when Running.</span></p>
        </div>
    @endif
@endsection
