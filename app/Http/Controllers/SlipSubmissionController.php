<?php

namespace App\Http\Controllers;

use App\Models\SlipSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\File;

class SlipSubmissionController extends Controller
{
    /**
     * Show slip submission form
     */
    public function create()
    {
        $user = Auth::user();
        
        // Get user's submission history
        $recentSubmissions = SlipSubmission::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $accounts = [
            'HBL (Habib Bank Limited)',
            'NBP (National Bank of Pakistan)',
            'UBL (United Bank Limited)',
            'MCB (Muslim Commercial Bank)',
            'ABL (Allied Bank Limited)',
            'Standard Chartered Bank',
            'Faysal Bank',
            'Bank Al Falah',
            'Askari Bank',
            'JS Bank',
            'Meezan Bank',
            'Bank Islam Pakistan',
            'Soneri Bank',
            'Bank of Punjab',
            'Sindh Bank',
            'Locker',
            'Ashraf Cash Rec',
            'Furqan Cash Rec',
            'Yasir Cash Rec',
            'Sohail Cash Rec',
            'Dukan Cash Rec'
        ];

        return view('slip-submission', compact('recentSubmissions', 'accounts'));
    }

    /**
     * Store slip submission
     */
    public function store(Request $request)
    {
        Log::info('Slip submission received', [
            'user_id' => Auth::id(),
            'request_data' => $request->except(['slip_image']),
            'has_file' => $request->hasFile('slip_image'),
            'file_info' => $request->hasFile('slip_image') ? [
                'original_name' => $request->file('slip_image')->getClientOriginalName(),
                'size' => $request->file('slip_image')->getSize(),
                'mime_type' => $request->file('slip_image')->getMimeType()
            ] : null
        ]);

        try {
            $user = Auth::user();

            // Custom validation messages
            $messages = [
                'account_name.required' => 'Please select an account.',
                'slip_image.required' => 'Please upload a slip image.',
                'slip_image.image' => 'The slip must be an image file (JPG, PNG, GIF).',
                'slip_image.max' => 'The slip image size must not exceed 5MB.',
                'slip_image.dimensions' => 'The slip image must be at least 200x200 pixels.',
            ];

            $validated = $request->validate([
                'account_name' => 'required|string|max:255',
                'description' => 'nullable|string|max:500',
                'slip_image' => [
                    'required',
                    'image',
                    'max:5120', // 5MB in KB
                    'dimensions:min_width=200,min_height=200'
                ]
            ], $messages);

            Log::info('Validation passed', ['validated_data' => $validated]);

            // Store slip image
            $slipImagePath = null;
            if ($request->hasFile('slip_image')) {
                try {
                    $file = $request->file('slip_image');
                    $filename = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
                    $slipImagePath = $file->storeAs(
                        'slip-submissions/' . date('Y/m'),
                        $filename,
                        'public'
                    );
                    
                    Log::info('File uploaded successfully', [
                        'path' => $slipImagePath,
                        'filename' => $filename
                    ]);
                } catch (\Exception $e) {
                    Log::error('File upload failed: ' . $e->getMessage());
                    return response()->json([
                        'success' => false,
                        'error' => 'Failed to upload slip image. Please try again.'
                    ], 500);
                }
            }

            // Create slip submission
            $slipSubmission = SlipSubmission::create([
                'user_id' => $user->id,
                'account_name' => $validated['account_name'],
                'description' => $validated['description'],
                'slip_image' => $slipImagePath,
                'status' => 'submitted'
            ]);

            Log::info('Slip submission created successfully', [
                'submission_id' => $slipSubmission->id,
                'user_id' => $user->id
            ]);

            // Check if this is an AJAX request
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Slip submitted successfully!',
                    'submission_id' => $slipSubmission->id,
                    'redirect_url' => route('slip-submission.success', $slipSubmission->id)
                ]);
            }

            // For regular form submission, redirect to success page
            return redirect()->route('slip-submission.success', $slipSubmission->id);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Validation failed', [
                'errors' => $e->validator->getMessageBag()->toArray(),
                'user_id' => Auth::id()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->validator->getMessageBag()
            ], 422);
            
        } catch (\Exception $e) {
            Log::error('Slip submission failed: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to submit slip. Please try again or contact support.',
                'debug_error' => app()->isLocal() ? $e->getMessage() : null
            ], 500);
        }
    }

    /**
     * Show slip submission success page
     */
    public function success(SlipSubmission $slipSubmission)
    {
        // Check if user owns this submission
        if ($slipSubmission->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this submission.');
        }

        $submission = $slipSubmission;
        return view('slip-submission-success', compact('submission'));
    }

    /**
     * Get user's slip submissions
     */
    public function getUserSubmissions()
    {
        $submissions = SlipSubmission::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'submissions' => $submissions
        ]);
    }

    /**
     * Show user's slip submissions page
     */
    public function userIndex(Request $request)
    {
        $user = Auth::user();
        $query = SlipSubmission::where('user_id', $user->id);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('account')) {
            $query->where('account_name', $request->account);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $submissions = $query->orderBy('created_at', 'desc')->paginate(15);

        // Append query parameters to pagination links
        $submissions->appends($request->query());

        $stats = [
            'submitted' => SlipSubmission::where('user_id', $user->id)->where('status', 'submitted')->count(),
            'reviewed' => SlipSubmission::where('user_id', $user->id)->where('status', 'reviewed')->count(),
            'total' => SlipSubmission::where('user_id', $user->id)->count()
        ];

        return view('user.slip-submissions', compact('submissions', 'stats'));
    }

    /**
     * Show user's slip submission details
     */
    public function userShow(SlipSubmission $slipSubmission)
    {
        // Check if user owns this submission
        if ($slipSubmission->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this submission.');
        }

        $slipSubmission->load(['reviewer']);
        $submission = $slipSubmission;
        
        return view('user.slip-submission-details', compact('submission'));
    }

    /**
     * Show user's slip image
     */
    public function getUserSlipImage(SlipSubmission $slipSubmission)
    {
        // Check if user owns this submission
        if ($slipSubmission->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this slip.');
        }

        if (!$slipSubmission->slip_image || !Storage::disk('public')->exists($slipSubmission->slip_image)) {
            abort(404);
        }

        return Storage::disk('public')->response($slipSubmission->slip_image);
    }

    /**
     * Admin: Get all slip submissions
     */
    public function adminIndex(Request $request)
    {
        $currentUser = Auth::user();
        $query = SlipSubmission::with(['user', 'reviewer']);

        // Restrict access based on admin role
        if ($currentUser->isSuperAdmin()) {
            // Superadmin can see everything - no additional restrictions
        } else if ($currentUser->isAdmin()) {
            // Regular admin can only see submissions from users they created
            $query->whereHas('user', function($q) use ($currentUser) {
                $q->where('created_by', $currentUser->id);
            });
        } else {
            // Non-admin users shouldn't access this, but just in case
            abort(403, 'Unauthorized access');
        }

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('user')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->user . '%')
                  ->orWhere('email', 'like', '%' . $request->user . '%');
            });
        }

        if ($request->filled('account')) {
            $query->where('account_name', $request->account);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $submissions = $query->orderBy('created_at', 'desc')->paginate(20);

        // Append query parameters to pagination links
        $submissions->appends($request->query());

        // Calculate stats based on admin permissions
        $statsQuery = SlipSubmission::query();
        if (!$currentUser->isSuperAdmin() && $currentUser->isAdmin()) {
            $statsQuery->whereHas('user', function($q) use ($currentUser) {
                $q->where('created_by', $currentUser->id);
            });
        }

        $stats = [
            'submitted' => (clone $statsQuery)->where('status', 'submitted')->count(),
            'reviewed' => (clone $statsQuery)->where('status', 'reviewed')->count(),
            'total' => $statsQuery->count()
        ];

        return view('admin.slip-submissions', compact('submissions', 'stats'));
    }

    /**
     * Admin: Show single slip submission
     */
    public function adminShow(SlipSubmission $slipSubmission)
    {
        $slipSubmission->load(['user', 'reviewer']);
        
        // Check if this is an AJAX request
        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'submission' => [
                    'id' => $slipSubmission->id,
                    'account_name' => $slipSubmission->account_name,
                    'description' => $slipSubmission->description,
                    'status' => $slipSubmission->status,
                    'admin_notes' => $slipSubmission->admin_notes,
                    'created_at' => $slipSubmission->created_at->toISOString(),
                    'reviewed_at' => $slipSubmission->reviewed_at ? $slipSubmission->reviewed_at->toISOString() : null,
                    'user' => [
                        'name' => $slipSubmission->user->name,
                        'email' => $slipSubmission->user->email,
                    ],
                    'reviewer' => $slipSubmission->reviewer ? [
                        'name' => $slipSubmission->reviewer->name,
                        'email' => $slipSubmission->reviewer->email,
                    ] : null
                ]
            ]);
        }
        
        return view('admin.slip-submissions.show', compact('slipSubmission'));
    }

    /**
     * Admin: Show review form for slip submission
     */
    public function adminReviewForm(SlipSubmission $slipSubmission)
    {
        $slipSubmission->load(['user', 'reviewer']);
        
        return view('admin.slip-submissions.review', compact('slipSubmission'));
    }

    /**
     * Admin: Show review page for slip submission (GET route)
     */
    public function showReview(SlipSubmission $slipSubmission)
    {
        $user = Auth::user();
        
        // Check admin permissions
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            abort(403, 'Unauthorized access. Admin privileges required.');
        }
        
        // Check if submission can be reviewed
        if ($slipSubmission->status !== 'submitted') {
            return redirect()->route('admin.slip-submissions.show', $slipSubmission->id)
                ->with('error', 'This submission has already been reviewed.');
        }
        
        $slipSubmission->load(['user', 'reviewer']);
        
        return view('admin.slip-submissions.review', compact('slipSubmission'));
    }

    /**
     * Admin: Review slip submission
     */
    public function adminReview(Request $request, SlipSubmission $slipSubmission)
    {
        $validated = $request->validate([
            'admin_notes' => 'nullable|string|max:1000'
        ]);

        try {
            $slipSubmission->update([
                'status' => 'reviewed',
                'admin_notes' => $validated['admin_notes'],
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Slip submission reviewed successfully!'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to review slip submission: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to review submission. Please try again.'
            ], 500);
        }
    }

    /**
     * Admin: Get slip image
     */
    public function getSlipImage(SlipSubmission $slipSubmission)
    {
        if (!$slipSubmission->slip_image || !Storage::disk('public')->exists($slipSubmission->slip_image)) {
            abort(404);
        }

        return Storage::disk('public')->response($slipSubmission->slip_image);
    }
}
