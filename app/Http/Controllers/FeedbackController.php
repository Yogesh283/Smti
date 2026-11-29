<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();
        if (! $user) {
            return redirect('/login?next='.urlencode('/#feedback'));
        }

        if (Feedback::query()->where('user_id', $user->id)->exists()) {
            return redirect('/#feedback')
                ->with('feedback_exists', true);
        }

        $data = $this->validated($request);

        Feedback::create([
            'user_id' => $user->id,
            'name' => trim($data['name']),
            'rating' => (int) $data['rating'],
            'comment' => trim($data['comment']),
            'is_visible' => true,
        ]);

        return redirect('/#feedback')
            ->with('feedback_ok', true);
    }

    public function update(Request $request, Feedback $feedback)
    {
        $user = $request->user();
        abort_unless($user && $feedback->user_id === $user->id, 403);

        $data = $this->validated($request);

        $feedback->update([
            'name' => trim($data['name']),
            'rating' => (int) $data['rating'],
            'comment' => trim($data['comment']),
        ]);

        return redirect('/#feedback')
            ->with('feedback_updated', true);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'name.required' => 'name_required',
            'rating.required' => 'rating_required',
            'rating.min' => 'rating_required',
            'rating.max' => 'rating_required',
            'comment.required' => 'comment_required',
            'comment.min' => 'comment_required',
            'comment.max' => 'comment_long',
        ]);
    }
}
