<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    /**
     * Show the feedback form (for lecturers & students).
     */
    public function create()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            abort(403, 'Admins cannot submit feedback.');
        }

        return view('feedback.create');
    }

    /**
     * Store feedback into the database.
     */
    public function store(Request $request)
    {

        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);


        Feedback::create([
            'user_id' => Auth::id(),
            'role' => Auth::user()->role,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return redirect()->route('feedback.create')->with('success', 'Feedback submitted successfully!');
    }

    /**
     * Display all feedback for admin only.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            abort(403, 'Only admins can view feedback.');
        }

        $feedbacks = \App\Models\Feedback::with('user')->latest()->get();


        return view('feedback.index', compact('feedbacks'));
    }

}
