<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\PollOption;
use Illuminate\Http\Request;

class PollController extends Controller
{
    public function index()
    {
        $polls = Poll::with('options', 'feedbackable')->get();
        return view('admin.polls.index', compact('polls'));
    }

    public function create()
    {
        $officials = [
            'brgyofficials' => \App\Models\Official::all(),
            'runningofficials' => \App\Models\RunningOfficial::all(),
            'runningsk' => \App\Models\RunningSK::all(),
            'currentsk' => \App\Models\CurrentSK::all(),
        ];
        return view('admin.polls.create', compact('officials'));
    }

    public function store(Request $request)
    {
        // Debug: Check if method is called
        \Log::info('PollController store method called', $request->all());

        $request->validate([
            'question' => 'required|string|max:255',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|max:255',
        ]);

        // Validate official selection - either 'official' field or 'feedbackable_type'/'feedbackable_id'
        if (!$request->has('official') && (!$request->has('feedbackable_type') || !$request->has('feedbackable_id'))) {
            return redirect()->back()->withErrors(['official' => 'Official selection is required.'])->withInput();
        }

        // Check if it's the old format (official field) or new format (feedbackable_type/id)
        if ($request->has('official')) {
            // Parse the official selection (format: "ModelClass:id")
            [$feedbackableType, $feedbackableId] = explode(':', $request->official);
            \Log::info('Parsed official (old format)', ['type' => $feedbackableType, 'id' => $feedbackableId]);
        } else {
            // Use the direct fields
            $feedbackableType = $request->feedbackable_type;
            $feedbackableId = $request->feedbackable_id;
            \Log::info('Using direct fields (new format)', ['type' => $feedbackableType, 'id' => $feedbackableId]);
        }

        // Check if the model exists (including trashed if supported)
        if (method_exists($feedbackableType, 'trashed')) {
            $model = $feedbackableType::withTrashed()->find($feedbackableId);
        } else {
            $model = $feedbackableType::find($feedbackableId);
        }
        if (!$model) {
            \Log::info('Model not found', ['type' => $feedbackableType, 'id' => $feedbackableId]);
            return redirect()->back()->withErrors(['official' => 'Selected official does not exist.'])->withInput();
        }
        \Log::info('Model found', ['model' => $model->toArray()]);

        $poll = Poll::create([
            'question' => $request->question,
            'feedbackable_type' => $feedbackableType,
            'feedbackable_id' => $feedbackableId,
        ]);

        foreach ($request->options as $optionText) {
            PollOption::create([
                'poll_id' => $poll->id,
                'option_text' => $optionText,
                'votes' => 0,
            ]);
        }

        return redirect()->route('admin.polls.index')->with('success', 'Poll created successfully.');
    }

    public function show(Poll $poll)
    {
        $poll->load('feedbackable'); // ✅ use feedbackable instead of candidate
        return view('admin.polls.show', compact('poll'));
    }

    public function edit(Poll $poll)
    {
        $poll->load('options');
        return view('admin.polls.edit', compact('poll'));
    }

    public function update(Request $request, Poll $poll)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|max:255',
        ]);

        $poll->update([
            'question' => $request->question,
            'feedbackable_type' => $request->feedbackable_type,
            'feedbackable_id' => $request->feedbackable_id,
        ]);

        // Delete existing options and create new ones
        $poll->options()->delete();

        foreach ($request->options as $optionText) {
            PollOption::create([
                'poll_id' => $poll->id,
                'option_text' => $optionText,
                'votes' => 0,
            ]);
        }

        return redirect()->route('admin.polls.index')->with('success', 'Poll updated successfully.');
    }

    public function destroy(Poll $poll)
    {
        $poll->delete();
        return redirect()->route('admin.polls.index')->with('success', 'Poll deleted successfully.');
    }
}