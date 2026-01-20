<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ServiceRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $serviceRecords = $user->serviceRecords()
            ->orderBy('service_date', 'desc')
            ->paginate(10);

        $stats = [
            'verified_hours' => $user->verified_hours,
            'pending_hours' => $user->pending_hours,
            'required_hours' => $user->required_hours,
            'progress_percentage' => $user->progress_percentage,
            'is_cleared' => $user->is_cleared,
            'total_records' => $user->serviceRecords()->count(),
            'pending_count' => $user->serviceRecords()->pending()->count(),
            'verified_count' => $user->serviceRecords()->verified()->count(),
            'rejected_count' => $user->serviceRecords()->rejected()->count(),
        ];

        return view('student.dashboard', compact('user', 'serviceRecords', 'stats'));
    }

    public function createService()
    {
        return view('student.service.create');
    }

    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'activity_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'service_date' => ['required', 'date', 'before_or_equal:today'],
            'hours_rendered' => ['required', 'numeric', 'min:0.5', 'max:12'], // Max 12 hours per day
            'location' => ['nullable', 'string', 'max:255'],
            'proof_image' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:5120'], // Max 5MB
        ], [
            'hours_rendered.max' => 'You cannot log more than 12 hours for a single day.',
            'service_date.before_or_equal' => 'Service date cannot be in the future.',
        ]);

        // Check if hours for the same date exceed 12
        $existingHours = auth()->user()->serviceRecords()
            ->whereDate('service_date', $validated['service_date'])
            ->sum('hours_rendered');

        if ($existingHours + $validated['hours_rendered'] > 12) {
            return back()->withErrors([
                'hours_rendered' => 'Total hours for this date would exceed 12 hours. You already have ' . $existingHours . ' hours logged.'
            ])->withInput();
        }

        // Handle file upload
        $proofPath = null;
        if ($request->hasFile('proof_image')) {
            $proofPath = $request->file('proof_image')->store('proofs/' . auth()->id(), 'public');
        }

        ServiceRecord::create([
            'user_id' => auth()->id(),
            'activity_name' => $validated['activity_name'],
            'description' => $validated['description'],
            'service_date' => $validated['service_date'],
            'hours_rendered' => $validated['hours_rendered'],
            'location' => $validated['location'],
            'proof_image' => $proofPath,
            'status' => 'pending',
        ]);

        return redirect()->route('student.dashboard')
            ->with('success', 'Service record submitted successfully! Waiting for CES office approval.');
    }

    public function showService(ServiceRecord $serviceRecord)
    {
        // Ensure student can only view their own records
        if ($serviceRecord->user_id !== auth()->id()) {
            abort(403);
        }

        return view('student.service.show', compact('serviceRecord'));
    }

    public function notifications()
    {
        $notifications = auth()->user()->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('student.notifications', compact('notifications'));
    }

    public function markNotificationRead($id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllNotificationsRead()
    {
        auth()->user()->notifications()->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
