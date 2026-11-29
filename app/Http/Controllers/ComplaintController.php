<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function create()
    {
        return view('website.complaint');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'mobile' => ['nullable', 'regex:/^[0-9]{10}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        Complaint::create([
            'user_id' => $request->user()?->id,
            'name' => trim($data['name']),
            'mobile' => $data['mobile'] ?? null,
            'email' => $data['email'] ?? null,
            'subject' => trim($data['subject']),
            'message' => trim($data['message']),
            'status' => 'open',
        ]);

        return redirect('/complaint')->with('complaint_ok', true);
    }
}
