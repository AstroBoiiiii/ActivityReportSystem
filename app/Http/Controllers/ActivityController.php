<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ActivityController extends Controller
{
    public function create()
    {
        if (!in_array(auth()->user()->role, ['lecturer', 'admin'])) {
            abort(403, 'Only lecturers can access this page.');
        }

        return view('activity.create');
    }



    public function store(Request $request)
    {

       $request->validate([
        'lecturer_id' => 'required|string',
        'lecturer_name' => 'required|string',
        'title' => 'required|string',
        'date' => 'required|date',
        'start_time' => 'required',
        'end_time' => 'required',
        'location' => 'required|string',
        'participants' => 'required|string',
        'organized_by' => 'required|string',
        'description' => 'nullable|string',
        'attachment' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
    ]);

        $activity = new Activity($request->all());
        $activity->created_by_user_id = Auth::id();
        $activity->save();



        // ✅ Store file using Storage facade
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('attachments', 'public');


            DB::table('attachments')->insert([
                'activity_id' => $activity->id,
                'file_path' => $path,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    }

    return redirect()->route('activity.create')->with('success', 'Activity submitted successfully!');
}

    public function index(Request $request)
    {
        $query = \App\Models\Activity::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('lecturer_name', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        $activities = $query->orderBy('date', 'desc')->get();

        return view('activity.index', compact('activities'));
    }

    public function edit($id)
    {
        $activity = Activity::findOrFail($id);

        $user = auth()->user();

        if ($activity->created_by_user_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        return view('activity.edit', compact('activity'));
    }

    public function update(Request $request, $id)
    {
        $activity = Activity::findOrFail($id);

        $request->validate([
            'lecturer_id' => 'required|string',
            'lecturer_name' => 'required|string',
            'title' => 'required|string',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
            'location' => 'required|string',
            'participants' => 'required|string',
            'organized_by' => 'required|string',
            'description' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
        ]);

        $activity->update($request->only([
            'lecturer_id',
            'lecturer_name',
            'title',
            'date',
            'start_time',
            'end_time',
            'location',
            'participants',
            'organized_by',
            'description',
        ]));

        // Handle new attachment
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('attachments', 'public');

            DB::table('attachments')->updateOrInsert(
                ['activity_id' => $activity->id],
                [
                    'file_path' => $path,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        return redirect()->route('activity.index')->with('success', 'Activity updated successfully!');
    }



    public function destroy($id)
    {
        $activity = Activity::findOrFail($id);
        $user = auth()->user();

        if ($activity->created_by_user_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // Delete attachment
        DB::table('attachments')->where('activity_id', $activity->id)->delete();

        $activity->delete();

        return redirect()->route('activity.index')->with('success', 'Activity deleted successfully.');
    }

    public function show($id)
    {
        $activity = Activity::findOrFail($id);

        $attachment = DB::table('attachments')->where('activity_id', $activity->id)->first();

        return view('activity.show', compact('activity', 'attachment'));
    }
}





{
    //
}
