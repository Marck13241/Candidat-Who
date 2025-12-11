<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Official;
use App\Models\RunningOfficial;
use App\Models\CurrentSK;
use App\Models\RunningSK;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::with('candidate')->paginate(10);
        if (request()->route()->getName() === 'user.projects.index') {
            return view('user.projects.index', compact('projects'));
        }
        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $candidateType = $request->query('candidate_type');
        $candidateId = $request->query('candidate_id');

        // Fetch all candidates for dropdown
        $candidates = collect();
        $officials = Official::all()->map(function ($official) {
            return [
                'id' => $official->id,
                'type' => 'Official',
                'name' => $official->full_name,
                'platform' => $official->platform,
            ];
        });
        $currentSKs = CurrentSK::all()->map(function ($currentSK) {
            return [
                'id' => $currentSK->id,
                'type' => 'CurrentSK',
                'name' => $currentSK->full_name,
                'platform' => $currentSK->platform,
            ];
        });
        $candidates = $candidates->merge($officials)->merge($currentSKs);

        return view('projects.create', compact('candidateType', 'candidateId', 'candidates'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:previous,current,upcoming',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'progress' => 'required|in:not started,in progress,completed,on hold',
            'candidate' => 'required',
            'images' => 'nullable|array',
            'images.*' => 'file|max:2048',
            'image_dates' => 'nullable|array',
            'image_dates.*' => 'date',
        ]);

        // Parse candidate from dropdown
        $candidateInput = $request->input('candidate');
        if (!preg_match('/^([A-Za-z]+):(\d+)$/', $candidateInput, $matches)) {
            return back()->withErrors(['candidate' => 'Invalid candidate selected.']);
        }

        $candidateType = $matches[1];
        $candidateId = (int) $matches[2];

        // Verify candidate exists
        $candidateClass = 'App\\Models\\' . $candidateType;
        if (!class_exists($candidateClass) || !$candidateClass::find($candidateId)) {
            return back()->withErrors(['candidate' => 'Invalid candidate selected.']);
        }

        if (!in_array($candidateType, ['Official', 'CurrentSK'])) {
            return back()->withErrors(['candidate' => 'Only current barangay officials and SK officials are allowed.']);
        }

        $validated['candidate_type'] = $candidateType;
        $validated['candidate_id'] = $candidateId;
        $validated['verified'] = true;

        // Handle multiple image uploads
        $images = [];
        if ($request->hasFile('images')) {
            $imageDates = $request->input('image_dates', []);
            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('projects', 'public');
                $date = isset($imageDates[$index]) ? $imageDates[$index] : now()->toDateString();
                $images[] = ['path' => $path, 'date' => $date];
            }
        }
        $validated['images'] = $images;

        Project::create($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $project->load('candidate');
        if (request()->route()->getName() === 'user.projects.show') {
            return view('user.projects.show', compact('project'));
        }
        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        // Fetch all candidates for dropdown
        $candidates = collect();
        $officials = Official::all()->map(function ($official) {
            return [
                'id' => $official->id,
                'type' => 'Official',
                'name' => $official->full_name,
            ];
        });
        $currentSKs = CurrentSK::all()->map(function ($currentSK) {
            return [
                'id' => $currentSK->id,
                'type' => 'CurrentSK',
                'name' => $currentSK->full_name,
            ];
        });
        $candidates = $candidates->merge($officials)->merge($currentSKs);

        $selected = $project->candidate_type . ':' . $project->candidate_id;

        return view('projects.edit', compact('project', 'candidates', 'selected'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:previous,current,upcoming',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'progress' => 'required|in:not started,in progress,completed,on hold',
            'candidate' => 'required',
            'images' => 'nullable|array',
            'images.*' => 'nullable|file|max:2048',
            'image_dates' => 'nullable|array',
            'image_dates.*' => 'nullable|date',
            'existing_images' => 'nullable|array',
            'existing_image_dates' => 'nullable|array',
        ]);

        // Parse candidate from dropdown
        $candidateInput = $request->input('candidate');
        if (!preg_match('/^([A-Za-z]+):(\d+)$/', $candidateInput, $matches)) {
            return back()->withErrors(['candidate' => 'Invalid candidate selected.']);
        }

        $candidateType = $matches[1];
        $candidateId = (int) $matches[2];

        // Verify candidate exists
        $candidateClass = 'App\\Models\\' . $candidateType;
        if (!class_exists($candidateClass) || !$candidateClass::find($candidateId)) {
            return back()->withErrors(['candidate' => 'Invalid candidate selected.']);
        }

        if (!in_array($candidateType, ['Official', 'CurrentSK'])) {
            return back()->withErrors(['candidate' => 'Only current barangay officials and SK officials are allowed.']);
        }

        $validated['candidate_type'] = $candidateType;
        $validated['candidate_id'] = $candidateId;

        // Handle multiple image uploads
        $images = [];
        // Keep existing images if not removed
        $existingImages = $request->input('existing_images', []);
        $existingImageDates = $request->input('existing_image_dates', []);
        $existingImageLabels = $request->input('existing_image_labels', []);
        foreach ($existingImages as $index => $path) {
            $date = isset($existingImageDates[$index]) ? $existingImageDates[$index] : now()->toDateString();
            $label = isset($existingImageLabels[$index]) ? $existingImageLabels[$index] : '';
            $images[] = ['path' => $path, 'date' => $date, 'label' => $label];
        }
        // Add new images only if provided
        if ($request->hasFile('images')) {
            $imageDates = $request->input('image_dates', []);
            $imageLabels = $request->input('image_labels', []);
            foreach ($request->file('images') as $index => $file) {
                if ($file) {
                    $path = $file->store('projects', 'public');
                    $date = isset($imageDates[$index]) ? $imageDates[$index] : now()->toDateString();
                    $label = isset($imageLabels[$index]) ? $imageLabels[$index] : '';
                    $images[] = ['path' => $path, 'date' => $date, 'label' => $label];
                }
            }
        }
        $validated['images'] = $images;

        $project->update($validated);

        return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        // Delete associated images if exists
        if ($project->images) {
            foreach ($project->images as $image) {
                \Storage::disk('public')->delete($image['path']);
            }
        }

        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully.');
    }

    /**
     * Verify the specified project.
     */
    public function verify(Project $project)
    {
        $admin = auth()->guard('admin')->user();
        if (!$admin || !$admin->isSuperAdmin()) {
            return redirect()->back()->with('error', 'Unauthorized.');
        }

        $project->update(['verified' => true]);

        return redirect()->back()->with('success', 'Project verified successfully.');
    }
}
