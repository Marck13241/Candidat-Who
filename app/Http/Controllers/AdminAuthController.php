<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use App\Models\Official;
use App\Models\CurrentSK;
use App\Models\RunningOfficial;
use App\Models\RunningSk;
use App\Models\Feedback;

class AdminAuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        // Redirect if already authenticated and verified
        if (Auth::guard('admin')->check()) {
            $admin = Auth::guard('admin')->user();
            if ($admin->isVerified()) {
                return redirect()->route('admin.home');
            }
        }
        
        return view('admin.login');
    }

    public function showLandingForm()
    {
        // Fetch current officials
        $captains = Official::with('feedbacks')->where('position', 'Barangay Captain')->get();
        $kagawads = Official::with('feedbacks')->where('position', 'Barangay Kagawad')->get();

        // Fetch current SK officials
        $currentSKOfficials = CurrentSK::with('feedbacks')->get();

        // Fetch running barangay officials
        $runningBarangayOfficials = RunningOfficial::with('feedbacks')->get();

        // Fetch running SK officials
        $runningSKOfficials = RunningSk::with('feedbacks')->get();

        // Fetch feedback statistics
        $feedbacks = Feedback::whereNull('feedbackable_type')
                             ->whereNull('feedbackable_id')
                             ->where('verified', true)
                             ->get();

        $totalFeedbacks = $feedbacks->count();
        $averageRating = $feedbacks->avg('rating') ?? 0;
        $ratingDistribution = [
            5 => $feedbacks->where('rating', 5)->count(),
            4 => $feedbacks->where('rating', 4)->count(),
            3 => $feedbacks->where('rating', 3)->count(),
            2 => $feedbacks->where('rating', 2)->count(),
            1 => $feedbacks->where('rating', 1)->count(),
        ];

        $feedbackStats = [
            'total_feedbacks' => $totalFeedbacks,
            'average_rating' => round($averageRating, 1),
            'rating_distribution' => $ratingDistribution
        ];

        return view('admin.new-landing', compact(
            'captains',
            'kagawads',
            'currentSKOfficials',
            'runningBarangayOfficials',
            'runningSKOfficials',
            'feedbackStats'
        ));
    }

    /**
     * Handle the admin login.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('admin')->attempt($credentials, true)) {
            $admin = Auth::guard('admin')->user();
            
            // Check if admin is verified
            if (!$admin->isVerified()) {
                Auth::guard('admin')->logout();
                
                $message = match($admin->verification_status) {
                    'pending' => 'Your admin account is pending verification by a Super Admin. Please wait for approval.',
                    'rejected' => 'Your admin account verification was rejected. Please contact a Super Admin.',
                    default => 'Your admin account is not verified. Please contact a Super Admin.'
                };
                
                return back()->withErrors(['email' => $message])->onlyInput('email');
            }
            
            $request->session()->regenerate();
            return redirect()->route('admin.home');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ])->onlyInput('email');
    }

    /**
     * Show the admin registration form.
     */
    public function showRegisterForm()
    {
        // Redirect if already authenticated and verified
        if (Auth::guard('admin')->check()) {
            $admin = Auth::guard('admin')->user();
            if ($admin->isVerified()) {
                return redirect()->route('admin.home');
            }
        }
        
        return view('admin.register');
    }

    /**
     * Handle admin registration with secret code verification.
     */
    public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:admins,email',
        'password' => 'required|string|min:8|confirmed',
        'id_document' => 'required|file|mimes:jpeg,png,jpg,pdf|max:5120', // 5MB max
        'selfie_with_id' => 'required', // we'll handle validation below
    ]);

    // Handle ID document upload
    $idDocumentPath = $request->file('id_document')->store('admin_id_documents', 'public');

    // ✅ Handle Selfie with ID (Base64 OR File)
    $selfiePath = null;

    if ($request->hasFile('selfie_with_id')) {
        // Case 1: Uploaded as a normal file
        $selfiePath = $request->file('selfie_with_id')->store('admin_selfie_with_id', 'public');
    } elseif ($request->selfie_with_id) {
        // Case 2: Sent as base64 string
        $image = $request->selfie_with_id;
        if (preg_match('/^data:image\/(\w+);base64,/', $image, $type)) {
            $image = substr($image, strpos($image, ',') + 1);
            $type = strtolower($type[1]); // jpg, png, gif

            $image = str_replace(' ', '+', $image);
            $imageName = uniqid() . '.' . $type;
            $path = storage_path('app/public/admin_selfie_with_id/' . $imageName);

            if (!file_exists(dirname($path))) {
                mkdir(dirname($path), 0755, true);
            }

            file_put_contents($path, base64_decode($image));
            $selfiePath = 'admin_selfie_with_id/' . $imageName;
        }
    }

    // Create admin with pending verification status
    $admin = \App\Models\Admin::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'id_document' => $idDocumentPath,
        'profile_picture' => $selfiePath,
        'verification_status' => 'pending',
        'is_super_admin' => false,
    ]);

    // Notify super admins about new admin registration
    app(\App\Services\NotificationService::class)->notifySuperAdminsAboutNewAdminRegistration($admin);

    return redirect()->route('admin.login')->with('success',
        'Registration submitted successfully! Your account is pending verification by a Super Admin. You will not be able to log in until verified.'
    );
}



    /**
     * Handle admin logout.
     */
    public function logout(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        // Log logout if admin was authenticated
        if ($admin) {
            \App\Models\ActivityLog::log('logged_out', null, "Admin {$admin->name} ({$admin->email}) logged out");
        }

        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function setRemember()
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->login(Auth::guard('admin')->user(), true);
            return back()->with('success', 'Remember me enabled for your session');
        }

        return redirect()->route('admin.login');
    }

    protected function redirectTo()
    {
        return route('user.home');
    }
}
