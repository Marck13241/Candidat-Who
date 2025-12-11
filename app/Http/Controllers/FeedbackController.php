<?php

namespace App\Http\Controllers;

use App\Models\Poll;
use App\Models\Feedback;
use App\Models\PollOption;
use Illuminate\Http\Request;
use App\Services\UserRoleService;

class FeedbackController extends Controller
{
    // Show all regular feedback or unified public feedback
    public function index(Request $request)
    {
        if (str_starts_with($request->route()->getName(), 'admin.')) {
            // Admin view
            $feedbacks = Feedback::whereNotNull('feedbackable_type')
                                 ->whereNotNull('feedbackable_id')
                                 ->with(['user', 'feedbackable'])
                                 ->latest()
                                 ->paginate(20);
            return view('admin.feedback.index', compact('feedbacks'));
        } else {
            // Public unified view
            $routeName = $request->route()->getName();
            if ($routeName === 'feedback.browse') {
                $tab = 'candidate';
            } elseif ($routeName === 'feedback.general') {
                $tab = 'general';
            } else {
                $tab = $request->get('tab', 'general');
            }

            // Load general feedbacks
            $generalQuery = Feedback::whereNull('feedbackable_type')
                                    ->whereNull('feedbackable_id')
                                    ->where('verified', true)
                                    ->with(['user']);

            if ($tab == 'general') {
                // Apply filters
                if ($request->has('search') && !empty($request->search)) {
                    $search = $request->search;
                    $generalQuery->where(function($q) use ($search) {
                        $q->where('message', 'like', "%{$search}%")
                          ->orWhere('subject', 'like', "%{$search}%")
                          ->orWhereHas('user', function($userQuery) use ($search) {
                              $userQuery->where('name', 'like', "%{$search}%");
                          });
                    });
                }

                if ($request->has('rating') && !empty($request->rating)) {
                    $generalQuery->where('rating', $request->rating);
                }

                $sortBy = $request->get('sort', 'latest');
                switch ($sortBy) {
                    case 'oldest':
                        $generalQuery->orderBy('created_at', 'asc');
                        break;
                    case 'rating_high':
                        $generalQuery->orderBy('rating', 'desc');
                        break;
                    case 'rating_low':
                        $generalQuery->orderBy('rating', 'asc');
                        break;
                    default:
                        $generalQuery->orderBy('created_at', 'desc');
                }
            }

            $generalFeedbacks = $generalQuery->paginate(12);

            // Load candidate feedbacks
            $candidateQuery = Feedback::where('verified', true)
                                      ->whereNotNull('feedbackable_type')
                                      ->whereNotNull('feedbackable_id')
                                      ->with(['user', 'feedbackable']);

            if ($tab == 'candidate') {
                // Apply filters
                if ($request->has('search') && !empty($request->search)) {
                    $search = $request->search;
                    $candidateQuery->where(function($q) use ($search) {
                        $q->where('message', 'like', "%{$search}%")
                          ->orWhere('subject', 'like', "%{$search}%")
                          ->orWhereHas('user', function($userQuery) use ($search) {
                              $userQuery->where('name', 'like', "%{$search}%");
                          })
                          ->orWhereHas('feedbackable', function($feedbackableQuery) use ($search) {
                              $feedbackableQuery->where('fname', 'like', "%{$search}%")
                                                ->orWhere('lname', 'like', "%{$search}%");
                          });
                    });
                }

                if ($request->has('type') && !empty($request->type)) {
                    $type = $request->type;
                    $modelClass = match($type) {
                        'runningofficial' => \App\Models\RunningOfficial::class,
                        'runningsk' => \App\Models\RunningSK::class,
                        'brgyofficial' => \App\Models\Official::class,
                        'currentsk' => \App\Models\CurrentSK::class,
                        default => null
                    };
                    if ($modelClass) {
                        $candidateQuery->where('feedbackable_type', $modelClass);
                    }
                }

                if ($request->has('rating') && !empty($request->rating)) {
                    $candidateQuery->where('rating', $request->rating);
                }

                $sortBy = $request->get('sort', 'latest');
                switch ($sortBy) {
                    case 'oldest':
                        $candidateQuery->orderBy('created_at', 'asc');
                        break;
                    case 'rating_high':
                        $candidateQuery->orderBy('rating', 'desc');
                        break;
                    case 'rating_low':
                        $candidateQuery->orderBy('rating', 'asc');
                        break;
                    default:
                        $candidateQuery->orderBy('created_at', 'desc');
                }
            }

            $candidateFeedbacks = $candidateQuery->paginate(12);

            return view('feedback.index', compact('generalFeedbacks', 'candidateFeedbacks'));
        }
    }

    // Show a single feedback
    public function show($id)
    {
        $feedback = Feedback::with(['user', 'feedbackable'])->findOrFail($id);
        return view('admin.feedback.show', compact('feedback'));
    }

    // Show feedback form for public users
    public function create(Request $request)
    {
        $polls = Poll::with('options')->get();

        $existingFeedback = null;
        if (UserRoleService::isAuthenticated()) {
            $currentUser = UserRoleService::getCurrentUser();
            if ($currentUser instanceof \App\Models\User) {
                $existingFeedback = Feedback::where('user_id', $currentUser->id)
                    ->where('feedbackable_type', $request->feedbackable_type)
                    ->where('feedbackable_id', $request->feedbackable_id)
                    ->first();
            }
        } elseif ($request->has('contact_email')) {
            $existingFeedback = Feedback::where('contact_email', $request->contact_email)
                ->where('feedbackable_type', $request->feedbackable_type)
                ->where('feedbackable_id', $request->feedbackable_id)
                ->first();
        }

        return view('feedback.create', compact('polls', 'existingFeedback'));
    }

    // Store feedback
    public function store(Request $request)
    {
        $rules = [
            'message' => 'required|string|max:1000',
            'subject' => 'nullable|string|max:255',
            'rating'  => 'nullable|integer|min:1|max:5',
            'poll_option_id' => 'nullable|exists:poll_options,id',
        ];

        if (!auth()->check()) {
            $rules['contact_email'] = 'required|email|max:255';
        } else {
            $rules['contact_email'] = 'nullable|email|max:255';
        }

        $request->validate($rules);

        $user_id = null;
        $contact_email = $request->contact_email;

        if (UserRoleService::isAuthenticated()) {
            $currentUser = UserRoleService::getCurrentUser();
            $contact_email = $request->contact_email ?: $currentUser->email;

            if ($currentUser instanceof \App\Models\User) {
                $user_id = $currentUser->id;
            }
            // For Admin model, user_id remains null
        }

        // Check if feedback already exists
        $existingFeedback = null;
        if ($user_id) {
            $existingFeedback = Feedback::where('user_id', $user_id)
                ->where('feedbackable_type', $request->feedbackable_type)
                ->where('feedbackable_id', $request->feedbackable_id)
                ->first();
        } elseif ($contact_email) {
            $existingFeedback = Feedback::where('contact_email', $contact_email)
                ->where('feedbackable_type', $request->feedbackable_type)
                ->where('feedbackable_id', $request->feedbackable_id)
                ->first();
        }

        $isUpdate = false;
        if ($existingFeedback) {
            // Update existing feedback
            $isUpdate = true;

            // Handle poll option change
            if ($existingFeedback->poll_option_id && $existingFeedback->poll_option_id != $request->poll_option_id) {
                $oldOption = PollOption::find($existingFeedback->poll_option_id);
                if ($oldOption) {
                    $oldOption->decrement('votes');
                }
            }

            $existingFeedback->update([
                'contact_email' => $contact_email,
                'subject' => $request->subject,
                'message' => $request->message,
                'rating' => $request->rating,
                'poll_option_id' => $request->poll_option_id,
                'verified' => true, // Ensure updated feedback is verified
            ]);

            $feedback = $existingFeedback;
        } else {
            // Create new feedback
            $feedback = Feedback::create([
                'user_id' => $user_id,
                'contact_email' => $contact_email,
                'feedbackable_type' => $request->feedbackable_type,
                'feedbackable_id'   => $request->feedbackable_id,
                'subject'           => $request->subject,
                'message'           => $request->message,
                'rating'            => $request->rating,
                'poll_option_id'    => $request->poll_option_id,
            ]);

            // Auto-verify all feedbacks (no moderation needed for public feedback)
            $feedback->verified = true;
            $feedback->save();
        }

        if ($request->poll_option_id) {
            $option = PollOption::find($request->poll_option_id);
            $option->increment('votes');
        }



        // Notify all verified admins about the new feedback (not updates)
        if (!$isUpdate) {
            $notificationService = app(\App\Services\NotificationService::class);
            $notificationService->notifyAdminsAboutNewFeedback($feedback);
        }

        // ✅ Correct JSON response check
        $message = $isUpdate ? 'Your feedback has been updated!' : 'Feedback successfully submitted!';
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    // Verify/unverify feedback
    public function verify(Request $request, $id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->verified = !$feedback->verified;
        $feedback->save();

        return redirect()->back()->with('success', 'Feedback verification status updated.');
    }

    // Verify/unverify general feedback
    public function generalVerify(Request $request, $id)
    {
        $feedback = Feedback::whereNull('feedbackable_type')
                            ->whereNull('feedbackable_id')
                            ->findOrFail($id);
        $feedback->verified = !$feedback->verified;
        $feedback->save();

        return redirect()->back()->with('success', 'General feedback verification status updated.');
    }

    // Delete feedback
    public function destroy($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->delete();

        return redirect()->back()->with('success', 'Feedback deleted successfully.');
    }

    // Show general feedback list (contact inquiries)
    public function generalIndex()
    {
        $feedbacks = Feedback::whereNull('feedbackable_type')
                             ->whereNull('feedbackable_id')
                             ->latest()
                             ->paginate(20);
        return view('admin.general-feedback.index', compact('feedbacks'));
    }

    // Show a single general feedback
    public function showGeneral($id)
    {
        $feedback = Feedback::whereNull('feedbackable_type')
                            ->whereNull('feedbackable_id')
                            ->findOrFail($id);

        return view('admin.general-feedback.show', compact('feedback'));
    }

    // Public feedback browse page
    public function browse(Request $request)
    {
        \Log::info('Feedback browse called', ['request' => $request->all()]);

        $query = Feedback::where('verified', true)
                          ->whereNotNull('feedbackable_type')
                          ->whereNotNull('feedbackable_id')
                          ->with(['user', 'feedbackable']);

        \Log::info('Initial query count', ['count' => $query->count()]);

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('message', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('feedbackable', function($feedbackableQuery) use ($search) {
                      $feedbackableQuery->where('fname', 'like', "%{$search}%")
                                        ->orWhere('lname', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by feedbackable type
        if ($request->has('type') && !empty($request->type)) {
            $type = $request->type;
            $modelClass = match($type) {
                'runningofficial' => \App\Models\RunningOfficial::class,
                'runningsk' => \App\Models\RunningSK::class,
                'brgyofficial' => \App\Models\Official::class,
                'currentsk' => \App\Models\CurrentSK::class,
                default => null
            };
            if ($modelClass) {
                $query->where('feedbackable_type', $modelClass);
            }
        }

        // Filter by rating
        if ($request->has('rating') && !empty($request->rating)) {
            $query->where('rating', $request->rating);
        }

        // Sort options
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'rating_high':
                $query->orderBy('rating', 'desc');
                break;
            case 'rating_low':
                $query->orderBy('rating', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $feedbacks = $query->paginate(12);

        \Log::info('Final feedbacks count', ['count' => $feedbacks->count(), 'total' => $feedbacks->total()]);

        return view('feedback.browse', compact('feedbacks'));
    }

    // Public general feedback browse page
    public function generalBrowse(Request $request)
    {
        \Log::info('General feedback browse called', ['request' => $request->all()]);

        $query = Feedback::whereNull('feedbackable_type')
                          ->whereNull('feedbackable_id')
                          ->where('verified', true)
                          ->with(['user']);

        \Log::info('Initial general query count', ['count' => $query->count()]);

        // Log total general feedbacks (verified and unverified)
        $totalGeneral = Feedback::whereNull('feedbackable_type')->whereNull('feedbackable_id')->count();
        \Log::info('Total general feedbacks in DB', ['total' => $totalGeneral]);

        $verifiedGeneral = Feedback::whereNull('feedbackable_type')->whereNull('feedbackable_id')->where('verified', true)->count();
        \Log::info('Verified general feedbacks in DB', ['verified' => $verifiedGeneral]);

        // Log IDs of verified general feedbacks for validation
        $verifiedFeedbacks = Feedback::whereNull('feedbackable_type')->whereNull('feedbackable_id')->where('verified', true)->pluck('id');
        \Log::info('Verified general feedback IDs', ['ids' => $verifiedFeedbacks->toArray()]);

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('message', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by rating
        if ($request->has('rating') && !empty($request->rating)) {
            $query->where('rating', $request->rating);
        }

        // Sort options
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'rating_high':
                $query->orderBy('rating', 'desc');
                break;
            case 'rating_low':
                $query->orderBy('rating', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $feedbacks = $query->paginate(12);

        \Log::info('Final general feedbacks count', ['count' => $feedbacks->count(), 'total' => $feedbacks->total()]);

        return view('feedback.general', compact('feedbacks'));
    }

    // API method to get feedback for a specific candidate
    public function getFeedback($type, $id)
    {
        $modelClass = match($type) {
            'runningofficial' => \App\Models\RunningOfficial::class,
            'runningsk' => \App\Models\RunningSK::class,
            'brgyofficial' => \App\Models\Official::class,
            'currentsk' => \App\Models\CurrentSK::class,
            'project' => \App\Models\Project::class,
            default => null
        };

        if (!$modelClass) {
            return response()->json(['error' => 'Invalid type'], 400);
        }

        $feedbacks = Feedback::where('verified', true)
                            ->where('feedbackable_type', $modelClass)
                            ->where('feedbackable_id', $id)
                            ->with(['user'])
                            ->orderBy('created_at', 'desc')
                            ->get();

        return response()->json($feedbacks);
    }

    // API method to get feedback stats for a specific candidate
    public function getStats($type, $id)
    {
        $modelClass = match($type) {
            'runningofficial' => \App\Models\RunningOfficial::class,
            'runningsk' => \App\Models\RunningSK::class,
            'brgyofficial' => \App\Models\Official::class,
            'currentsk' => \App\Models\CurrentSK::class,
            default => null
        };

        if (!$modelClass) {
            return response()->json(['error' => 'Invalid type'], 400);
        }

        $feedbacks = Feedback::where('verified', true)
                            ->where('feedbackable_type', $modelClass)
                            ->where('feedbackable_id', $id)
                            ->get();

        $totalFeedbacks = $feedbacks->count();
        $averageRating = $feedbacks->avg('rating') ?? 0;
        $pollVotes = $feedbacks->whereNotNull('poll_option_id')->count();
        $ratingDistribution = [
            5 => $feedbacks->where('rating', 5)->count(),
            4 => $feedbacks->where('rating', 4)->count(),
            3 => $feedbacks->where('rating', 3)->count(),
            2 => $feedbacks->where('rating', 2)->count(),
            1 => $feedbacks->where('rating', 1)->count(),
        ];

        // Get polls related to this candidate
        $polls = Poll::where('feedbackable_type', $modelClass)->where('feedbackable_id', $id)->with('options')->get()->map(function ($poll) {
            $options = $poll->options->map(function ($option) {
                return [
                    'id' => $option->id,
                    'option_text' => $option->option_text,
                    'votes' => $option->votes
                ];
            });
            return [
                'id' => $poll->id,
                'question' => $poll->question,
                'options' => $options
            ];
        });

        return response()->json([
            'total_feedbacks' => $totalFeedbacks,
            'average_rating' => round($averageRating, 1),
            'poll_votes' => $pollVotes,
            'rating_distribution' => $ratingDistribution,
            'polls' => $polls
        ]);
    }

    public function polls()
    {
        $polls = Poll::with(['options', 'feedbackable'])->get()->groupBy(function($poll) {
            return $poll->feedbackable ? $poll->feedbackable->name : 'Unknown Official';
        });
        return view('feedback.polls', compact('polls'));
    }

    public function votePoll(Request $request)
    {
        try {
            $validator = \Validator::make($request->all(), [
                'poll_option_id' => 'required|exists:poll_options,id',
                'feedbackable_type'=> 'nullable|string',
                'feedbackable_id'  => 'nullable|integer',
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => 'Validation failed', 'details' => $validator->errors()], 422);
            }

            // Restrict admin and superadmin from voting
            if (UserRoleService::isAdmin() || UserRoleService::isSuperAdmin()) {
                return response()->json(['error' => 'Admins and Superadmins are not allowed to vote on polls'], 403);
            }

            $pollOption = PollOption::find($request->poll_option_id);
            if (! $pollOption) {
                return response()->json(['error' => 'Poll option not found'], 404);
            }

            $pollId = $pollOption->poll_id;

            // Check if authenticated user has already voted
            if (auth()->check()) {
                $userVote = Feedback::where('user_id', auth()->id())
                                    ->whereHas('pollOption', fn($q) => $q->where('poll_id', $pollId))
                                    ->first();

                if ($userVote) {
                    return response()->json(['error' => 'You have already voted on this poll'], 400);
                }
            } else {
                // For guests: check by IP address to prevent multiple votes from same IP
                $userIp = $request->ip();
                $existingVote = Feedback::whereHas('pollOption', function($query) use ($pollId) {
                                        $query->where('poll_id', $pollId);
                                    })
                                    ->where('user_ip', $userIp)
                                    ->first();

                if ($existingVote) {
                    return response()->json(['error' => 'You have already voted on this poll from this device'], 400);
                }

                // For guests: use session to prevent multiple votes
                $votedPolls = session()->get('voted_polls', []);
                if (in_array($pollId, $votedPolls)) {
                    return response()->json(['error' => 'You have already voted on this poll'], 400);
                }
            }

            // Save feedback
            $feedback = Feedback::create([
                'user_id' => auth()->check() ? auth()->id() : null,
                'user_ip' => $request->ip(),
                'feedbackable_type' => $request->feedbackable_type,
                'feedbackable_id' => $request->feedbackable_id,
                'poll_option_id' => $request->poll_option_id,
                'verified' => true,
            ]);

            $pollOption->increment('votes');

            // Mark poll as voted in session for guests
            if (!auth()->check()) {
                $votedPolls = session()->get('voted_polls', []);
                $votedPolls[] = $pollId;
                session()->put('voted_polls', $votedPolls);
            }

            return response()->json(['success' => 'Vote submitted successfully']);
        } catch (\Throwable $e) {
            \Log::error('votePoll exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request' => $request->all(),
            ]);

            return response()->json([
                'error' => 'Internal Server Error',
                'message' => config('app.debug') ? $e->getMessage() : 'Internal Server Error'
            ], 500);
        }
    }
}
