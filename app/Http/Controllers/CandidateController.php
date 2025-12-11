<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Official;
use App\Models\RunningOfficial;
use App\Models\CurrentSk;
use App\Models\RunningSk;
use App\Models\Candidate;

class CandidateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->input('query');
        $type = $request->input('type'); // New: filter by type

        $tables = [
            'official' => ['model' => Official::class, 'name_fields' => ['fname', 'middle_initial', 'lname'], 'position' => 'position', 'label' => 'Barangay Officials'],
            'running_official' => ['model' => RunningOfficial::class, 'name_fields' => ['fname', 'middle_initial', 'lname'], 'position' => 'position', 'label' => 'Running Officials'],
            'current_sk' => ['model' => CurrentSk::class, 'name_fields' => ['fname', 'middle_initial', 'lname'], 'position' => 'position', 'label' => 'Current SK Officials'],
            'running_sk' => ['model' => RunningSk::class, 'name_fields' => ['fname', 'middle_initial', 'lname'], 'position' => 'position', 'label' => 'Running SK Officials'],
        ];

        $candidates = collect();

        if ($type && isset($tables[$type])) {
            $table = $tables[$type];
            $candidates = $candidates->merge(
                $table['model']::when($query, function($q) use ($query, $table) {
                    return $q->where(function($subQuery) use ($query, $table) {
                        // Search name fields
                        if (isset($table['name_fields'])) {
                            foreach ($table['name_fields'] as $field) {
                                $subQuery->orWhere($field, 'like', "%{$query}%");
                            }
                        }

                        // Search position if exists
                        if (!empty($table['position'])) {
                            $subQuery->orWhere($table['position'], 'like', "%{$query}%");
                        }
                    });
                })->get()
            );
        } else {
            // If no type selected, show all but group or something, but for comparison, perhaps require type
            foreach ($tables as $key => $table) {
                $candidates = $candidates->merge(
                    $table['model']::when($query, function($q) use ($query, $table) {
                        return $q->where(function($subQuery) use ($query, $table) {
                            // Search name fields
                            if (isset($table['name_fields'])) {
                                foreach ($table['name_fields'] as $field) {
                                    $subQuery->orWhere($field, 'like', "%{$query}%");
                                }
                            }

                            // Search position if exists
                            if (!empty($table['position'])) {
                                $subQuery->orWhere($table['position'], 'like', "%{$query}%");
                            }
                        });
                    })->get()
                );
            }
        }

        // Determine if this is an admin request
        $isAdmin = str_starts_with(request()->route()->getName(), 'admin.') ||
                   auth('admin')->check() ||
                   str_contains(request()->path(), 'admin');

        $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';

        return view('candidates.index', compact('candidates', 'query', 'type', 'tables', 'layout'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Show compare selection page or process comparison.
     */
    public function compare(Request $request)
    {
        Log::info('CandidateController compare method called', [
            'method' => $request->method(),
            'route_name' => $request->route() ? $request->route()->getName() : 'no route',
            'path' => $request->path(),
            'is_ajax' => $request->ajax(),
        ]);

        // Define candidate tables/types
        $tables = [
            'official' => [
                'model' => \App\Models\Official::class,
                'name_fields' => ['fname', 'middle_initial', 'lname'],
                'position' => 'position',
                'label' => 'Barangay Officials'
            ],
            'running_official' => [
                'model' => \App\Models\RunningOfficial::class,
                'name_fields' => ['fname', 'middle_initial', 'lname'],
                'position' => 'position',
                'label' => 'Running Officials'
            ],
            'current_sk' => [
                'model' => \App\Models\CurrentSk::class,
                'name_fields' => ['fname', 'middle_initial', 'lname'],
                'position' => 'position',
                'label' => 'Current SK Officials'
            ],
            'running_sk' => [
                'model' => \App\Models\RunningSk::class,
                'name_fields' => ['fname', 'middle_initial', 'lname'],
                'position' => 'position',
                'label' => 'Running SK Officials'
            ],
        ];

        $isAdmin = str_starts_with($request->route()->getName(), 'admin.') ||
                auth('admin')->check() ||
                str_contains($request->path(), 'admin');
        $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';

        // ----------------------
        // GET request - selection page
        // ----------------------
        if ($request->isMethod('get')) {
            $query = $request->input('query');
            $type = $request->input('type');

            $candidates = collect();

            if ($type && isset($tables[$type])) {
                $table = $tables[$type];
                $candidates = $table['model']::when($query, function ($q) use ($query, $table) {
                    return $q->where(function ($subQuery) use ($query, $table) {
                        foreach ($table['name_fields'] as $field) {
                            $subQuery->orWhere($field, 'like', "%{$query}%");
                        }
                        if (!empty($table['position'])) {
                            $subQuery->orWhere($table['position'], 'like', "%{$query}%");
                        }
                    });
                })->get();
            }

            return view('candidates.compare', compact('candidates', 'query', 'type', 'tables', 'layout'));
        }

        // ----------------------
        // POST request - compare selected candidates
        // ----------------------
        $selected = $request->input('selected', []);

        if (count($selected) !== 2) {
            $msg = 'Please select exactly 2 candidates to compare.';
            return $request->ajax() 
                ? response()->json(['error' => $msg]) 
                : back()->with('error', $msg);
        }

        $selectedCandidates = collect();

        foreach ($selected as $item) {
            if (!str_contains($item, '-')) continue;

            [$typeKey, $id] = explode('-', $item, 2);

            $typeKey = strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $typeKey)); 
            // Converts "RunningOfficial" => "running_official"

            if (!isset($tables[$typeKey])) continue;

            $model = $tables[$typeKey]['model'];

            // Only load relationships that exist
            $relationships = [];
            if (method_exists($model, 'feedbacks')) {
                $relationships[] = 'feedbacks';
            }
            if (method_exists($model, 'credentialProofs')) {
                $relationships[] = 'credentialProofs';
            }

            $candidate = $model::with($relationships)->find($id);

            if ($candidate) {
                // Calculate stats for the candidate
                $feedbacks = \App\Models\Feedback::where('verified', true)
                    ->where('feedbackable_type', $model)
                    ->where('feedbackable_id', $candidate->id)
                    ->get();

                $candidate->total_feedbacks = $feedbacks->count();
                $candidate->average_rating = $feedbacks->avg('rating') ?? 0;
                $candidate->poll_votes = $feedbacks->whereNotNull('poll_option_id')->count();

                $selectedCandidates->push($candidate);
            }
        }

        // Validate selected candidates
        if ($selectedCandidates->count() !== 2) {
            $msg = 'Invalid candidates selected.';
            return $request->ajax() 
                ? response()->json(['error' => $msg]) 
                : back()->with('error', $msg);
        }

        $positions = $selectedCandidates->pluck('position')->unique();
        if ($positions->count() !== 1) {
            $msg = 'You can only compare candidates with the same position (e.g., Captain to Captain, Kagawad to Kagawad).';
            return $request->ajax() 
                ? response()->json(['error' => $msg]) 
                : back()->with('error', $msg);
        }

        $candidates = $selectedCandidates;

        // Type label for display
        $firstTypeKey = explode('-', $selected[0])[0];
        $typeLabel = $tables[$firstTypeKey]['label'] ?? 'Candidates';

        // Back route
        $backRoute = $isAdmin ? route('admin.candidates.index') : route('search');

        // AJAX modal rendering
        if ($request->ajax()) {
            $html = view('candidates.compare_modal', compact('candidates'))->render();
            return response()->json(['html' => $html]);
        }

        return view('candidates.compare_results', compact(
            'candidates', 'layout', 'typeLabel', 'backRoute', 'isAdmin'
        ));
    }
}
