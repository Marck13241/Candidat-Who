<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        $recentProjects = \App\Models\Project::where('verified', true)
            ->with('candidate')
            ->latest()
            ->take(5)
            ->get();

        // Collect recent images from projects
        $recentImages = collect();
        foreach ($recentProjects as $project) {
            if ($project->images && count($project->images) > 0) {
                foreach ($project->images as $image) {
                    $recentImages->push([
                        'path' => $image['path'],
                        'date' => $image['date'],
                        'project_title' => $project->title,
                        'candidate_name' => $project->candidate->full_name ?? 'Unknown'
                    ]);
                }
            }
        }
        $recentImages = $recentImages->sortByDesc('date')->take(10);

        return view('user.home', compact('recentProjects', 'recentImages'));
    }

    public function editProfile()
    {
        $user = auth('web')->user();
        return view('user.profile.edit', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth('web')->id(),
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = auth('web')->user();

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if exists
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            // Store new profile picture
            $data['profile_picture'] = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        $user->update($data);

        return redirect()->route('user.home')->with('success', 'Profile updated successfully!');
    }
}
