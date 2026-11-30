@php
    use App\Models\Project;
    $projectRows = isset($projects) ? $projects : Project::query()->publicActive()->ordered()->get();
    $style = $style ?? 'cards';
@endphp

@if ($style === 'tiles')
    <div class="tile-grid">
        @foreach ($projectRows as $project)
            <a class="tile" style="background: {{ $project->color }}" href="{{ url('/app/projects') }}#{{ $project->slug }}">
                <span class="tile-no">{{ $project->sort_order }}</span>
                <span class="lang-hi">{{ $project->title_hi }}</span><span class="lang-en">{{ $project->title_en }}</span>
            </a>
        @endforeach
    </div>
@elseif ($style === 'rows')
    <div class="app-list">
        @foreach ($projectRows as $project)
            <a id="{{ $project->slug }}" class="app-row" href="{{ $project->canDonate() ? url('/donate') : url('/projects/'.$project->slug) }}">
                <span class="num" style="background: {{ $project->color }}">{{ $project->sort_order }}</span>
                <span>
                    <strong><span class="lang-hi">{{ $project->title_hi }}</span><span class="lang-en">{{ $project->title_en }}</span></strong><br>
                    <small>{{ $project->statusLabelHi() }} · <span class="lang-hi">{{ $project->lead_hi }}</span><span class="lang-en">{{ $project->lead_en }}</span></small>
                </span>
            </a>
        @endforeach
    </div>
@elseif ($style === 'picks')
    @php $first = $projectRows->first(); @endphp
    <input type="hidden" data-project-input value="{{ $first?->slug }}">
    <div class="project-picks">
        @foreach ($projectRows as $project)
            <button class="project-pick {{ $loop->first ? 'is-selected' : '' }}" type="button" data-project-card="{{ $project->slug }}">
                {{ $project->sort_order }}. <span class="lang-hi">{{ $project->title_hi }}</span><span class="lang-en">{{ $project->title_en }}</span>
                <small>{{ $project->statusLabelHi() }}</small>
            </button>
        @endforeach
    </div>
@else
    <div class="project-grid">
        @foreach ($projectRows as $project)
            <article id="{{ $project->slug }}" class="project-card">
                @if ($project->imageUrl())
                    <div class="project-shot"><img src="{{ $project->imageUrl() }}" alt="" loading="lazy"></div>
                @endif
                <div class="project-top">
                    <span class="num" style="background: {{ $project->color }}">{{ $project->sort_order }}</span>
                    <div>
                        <h3><span class="lang-hi">{{ $project->title_hi }}</span><span class="lang-en">{{ $project->title_en }}</span></h3>
                        <p class="lead"><span class="badge">{{ $project->statusLabelHi() }}</span> · <span class="lang-hi">{{ $project->lead_hi }}</span><span class="lang-en">{{ $project->lead_en }}</span></p>
                    </div>
                </div>
                <p><span class="lang-hi">{{ $project->summary_hi }}</span><span class="lang-en">{{ $project->summary_en }}</span></p>
                <div class="card-actions">
                    @if ($project->isRunning())
                        <a class="btn btn-line" href="{{ url('/projects/'.$project->slug) }}"><span class="lang-hi">विवरण देखें</span><span class="lang-en">View details</span></a>
                        @if ($project->canDonate())
                            <a class="btn btn-red" href="{{ url('/donate') }}"><span class="lang-hi">सहयोग करें</span><span class="lang-en">Donate Now</span></a>
                        @endif
                    @endif
                </div>
            </article>
        @endforeach
    </div>
@endif
