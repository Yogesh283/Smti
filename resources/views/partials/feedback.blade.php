<section class="section" id="feedback">
    <div class="section-head">
        <div>
            <h2><span class="lang-hi">फीडबैक</span><span class="lang-en">Feedback</span></h2>
            <p class="muted">
                <span class="lang-hi">लोगों के नाम, रेटिंग और कमेंट यहाँ दिखते हैं। एक यूज़र एक ही फीडबैक दे सकता है — बाद में सिर्फ खुद का एडिट।</span>
                <span class="lang-en">Names, ratings and comments appear here. Each user can submit once — then only edit their own.</span>
            </p>
            @if (($feedbackCount ?? 0) > 0)
                <p class="feedback-avg">
                    <span class="lang-hi">औसत रेटिंग</span><span class="lang-en">Average rating</span>:
                    <strong>{{ number_format($avgRating ?? 0, 1) }} / 5</strong>
                    · {{ $feedbackCount }} <span class="lang-hi">फीडबैक</span><span class="lang-en">reviews</span>
                </p>
            @endif
        </div>
    </div>

    @if (session('feedback_ok'))
        <p class="panel feedback-ok">
            <span class="lang-hi">धन्यवाद। आपका फीडबैक सेव हो गया।</span>
            <span class="lang-en">Thank you. Your feedback has been saved.</span>
        </p>
    @endif
    @if (session('feedback_updated'))
        <p class="panel feedback-ok">
            <span class="lang-hi">आपका फीडबैक अपडेट हो गया।</span>
            <span class="lang-en">Your feedback was updated.</span>
        </p>
    @endif
    @if (session('feedback_exists'))
        <p class="panel feedback-ok">
            <span class="lang-hi">आप पहले फीडबैक दे चुके हो। नीचे से एडिट करें।</span>
            <span class="lang-en">You already submitted feedback. Edit it below.</span>
        </p>
    @endif

    @guest
        <p class="panel">
            <span class="lang-hi">फीडबैक देने के लिए लॉगिन करें।</span>
            <span class="lang-en">Please log in to leave feedback.</span>
            <a class="btn btn-blue" href="{{ url('/login').'?next='.urlencode('/#feedback') }}"><span class="lang-hi">लॉगिन</span><span class="lang-en">Login</span></a>
        </p>
    @else
        @if ($myFeedback ?? null)
            <div class="panel feedback-mine">
                <div class="li-edit-head">
                    <h3><span class="lang-hi">आपका फीडबैक</span><span class="lang-en">Your feedback</span></h3>
                    <button class="btn btn-line" type="button" data-feedback-edit-toggle>
                        <span class="lang-hi">एडिट करें</span><span class="lang-en">Edit</span>
                    </button>
                </div>
                <div data-feedback-view>
                    <p><strong>{{ $myFeedback->name }}</strong>
                        <span class="feedback-stars">
                            @for ($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= $myFeedback->rating ? 'is-on' : '' }}">★</span>
                            @endfor
                        </span>
                    </p>
                    <p>{{ $myFeedback->comment }}</p>
                </div>
                <form class="form" method="POST" action="{{ url('/feedback/'.$myFeedback->id) }}" data-feedback-edit hidden>
                    @csrf
                    @method('PUT')
                    <div class="feedback-form-grid">
                        <label class="field">
                            <span class="lang-hi">आपका नाम</span><span class="lang-en">Your name</span>
                            <input type="text" name="name" value="{{ old('name', $myFeedback->name) }}" required maxlength="80">
                        </label>
                        <label class="field">
                            <span class="lang-hi">रेटिंग (1–5)</span><span class="lang-en">Rating (1–5)</span>
                            <select name="rating" required>
                                @foreach ([5,4,3,2,1] as $star)
                                    <option value="{{ $star }}" @selected(old('rating', $myFeedback->rating) == $star)>{{ $star }} ★</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <label class="field">
                        <span class="lang-hi">आपका कमेंट</span><span class="lang-en">Your comment</span>
                        <textarea name="comment" rows="4" required maxlength="1000">{{ old('comment', $myFeedback->comment) }}</textarea>
                    </label>
                    <div class="id-issue-actions">
                        <button class="btn btn-blue" type="submit"><span class="lang-hi">सेव करें</span><span class="lang-en">Save</span></button>
                        <button class="btn btn-line" type="button" data-feedback-edit-cancel><span class="lang-hi">रद्द</span><span class="lang-en">Cancel</span></button>
                    </div>
                </form>
            </div>
        @else
            <form class="panel form feedback-form" method="POST" action="{{ url('/feedback') }}">
                @csrf
                <div class="feedback-form-grid">
                    <label class="field">
                        <span class="lang-hi">आपका नाम</span><span class="lang-en">Your name</span>
                        <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" required maxlength="80">
                    </label>
                    <label class="field">
                        <span class="lang-hi">रेटिंग (1–5)</span><span class="lang-en">Rating (1–5)</span>
                        <select name="rating" required>
                            @foreach ([5,4,3,2,1] as $star)
                                <option value="{{ $star }}" @selected(old('rating', 5) == $star)>{{ $star }} ★</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <label class="field">
                    <span class="lang-hi">आपका कमेंट / फीडबैक</span><span class="lang-en">Your comment / feedback</span>
                    <textarea name="comment" rows="4" required maxlength="1000">{{ old('comment') }}</textarea>
                </label>
                @error('comment')
                    <p class="form-error"><span class="lang-hi">कम से कम कुछ शब्द लिखें।</span><span class="lang-en">Please write at least a few words.</span></p>
                @enderror
                <button class="btn btn-blue" type="submit"><span class="lang-hi">फीडबैक भेजें</span><span class="lang-en">Send feedback</span></button>
            </form>
        @endif
    @endguest

    <div class="feedback-list">
        @forelse ($feedbacks ?? [] as $item)
            <article class="feedback-card">
                <div class="feedback-head">
                    <strong>{{ $item->name }}</strong>
                    <span class="feedback-stars" aria-label="{{ $item->rating }} / 5">
                        @for ($i = 1; $i <= 5; $i++)
                            <span class="{{ $i <= $item->rating ? 'is-on' : '' }}">★</span>
                        @endfor
                    </span>
                </div>
                <p>{{ $item->comment }}</p>
                <p class="fine">{{ $item->created_at->timezone('Asia/Kolkata')->format('d M Y') }}</p>
            </article>
        @empty
            <p class="muted"><span class="lang-hi">अभी कोई फीडबैक नहीं है। पहले बनें।</span><span class="lang-en">No feedback yet. Be the first.</span></p>
        @endforelse
    </div>
</section>
