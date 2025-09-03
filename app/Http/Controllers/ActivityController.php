<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;

class ActivityController extends Controller
{
    // Show create form
    public function create()
    {
        return view('activities.create');
    }

    // Store new activity
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'status' => 'required|in:Pending,Done',
        ]);

        Activity::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'remark' => $request->remark,
            'status' => $request->status,
        ]);

        return redirect()->route('activities.create')->with('success', 'Activity saved!');
    }

    // List all activities
    public function index()
    {
        $activities = Activity::with('updater')->where('user_id', auth()->id())->latest()->get();
        return view('activities.index', compact('activities'));
    }

    // Update only status
    public function updateStatus(Request $request, Activity $activity)
    {
        if ($activity->user_id !== auth()->id()) abort(403);

        $request->validate([
            'status' => 'required|in:Pending,Done',
        ]);

        $activity->update([
            'status' => $request->status,
            'updated_by' => auth()->id(), // capture updater
        ]);

        return redirect()->route('activities.index')->with('success', 'Status updated!');
    }

    // Show edit form
    public function edit(Activity $activity)
    {
        if ($activity->user_id !== auth()->id()) abort(403);
        return view('activities.edit', compact('activity'));
    }

    // Update activity
    public function update(Request $request, Activity $activity)
    {
        if ($activity->user_id !== auth()->id()) abort(403);

        $request->validate([
            'status' => 'required|in:Pending,Done',
            'remark' => 'nullable|string',
        ]);

        $activity->update([
            'status' => $request->status,
            'remark' => $request->remark,
            'updated_by' => auth()->id(),
        ]);

        return redirect()->route('activities.index')->with('success', 'Activity updated successfully!');
    }

    // Activity report with date filtering
    public function report(Request $request)
    {
        $query = Activity::with('updater')
            ->where('user_id', auth()->id());

        // Apply date filter if user selected a range
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('updated_at', [$request->start_date, $request->end_date]);
        }

        $activities = $query->orderBy('updated_at', 'desc')->get();

        return view('activities.report', compact('activities'));
    }
}
