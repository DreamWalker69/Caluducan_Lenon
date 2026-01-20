<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRecord;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $pendingRecords = ServiceRecord::with('user')
            ->pending()
            ->orderBy('created_at', 'asc')
            ->paginate(10);

        $stats = [
            'pending_count' => ServiceRecord::pending()->count(),
            'verified_today' => ServiceRecord::verified()
                ->whereDate('verified_at', today())
                ->count(),
            'total_students' => User::students()->count(),
            'cleared_students' => User::students()->get()->filter(fn($u) => $u->is_cleared)->count(),
        ];

        return view('admin.dashboard', compact('pendingRecords', 'stats'));
    }

    public function verificationQueue()
    {
        $pendingRecords = ServiceRecord::with('user')
            ->pending()
            ->orderBy('created_at', 'asc')
            ->paginate(15);

        return view('admin.verification-queue', compact('pendingRecords'));
    }

    public function showRecord(ServiceRecord $serviceRecord)
    {
        $serviceRecord->load('user');
        return view('admin.record-detail', compact('serviceRecord'));
    }

    public function approveRecord(ServiceRecord $serviceRecord)
    {
        if (!$serviceRecord->isPending()) {
            return back()->with('error', 'This record has already been processed.');
        }

        $serviceRecord->approve(auth()->id());

        return redirect()->route('admin.verification-queue')
            ->with('success', 'Service record approved successfully!');
    }

    public function rejectRecord(Request $request, ServiceRecord $serviceRecord)
    {
        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        if (!$serviceRecord->isPending()) {
            return back()->with('error', 'This record has already been processed.');
        }

        $serviceRecord->reject(auth()->id(), $request->rejection_reason);

        return redirect()->route('admin.verification-queue')
            ->with('success', 'Service record rejected.');
    }

    public function students()
    {
        $students = User::students()
            ->withCount(['serviceRecords as total_records'])
            ->orderBy('name')
            ->paginate(20);

        return view('admin.students', compact('students'));
    }

    public function studentDetail(User $user)
    {
        if (!$user->isStudent()) {
            abort(404);
        }

        $serviceRecords = $user->serviceRecords()
            ->orderBy('service_date', 'desc')
            ->paginate(15);

        return view('admin.student-detail', compact('user', 'serviceRecords'));
    }

    public function reports()
    {
        $courses = User::students()
            ->select('course')
            ->distinct()
            ->pluck('course');

        return view('admin.reports', compact('courses'));
    }

    public function generateReport(Request $request)
    {
        $request->validate([
            'report_type' => ['required', 'in:cleared,all,pending'],
            'course' => ['nullable', 'string'],
        ]);

        $query = User::students()->with(['serviceRecords' => function($q) {
            $q->verified();
        }]);

        if ($request->course) {
            $query->where('course', $request->course);
        }

        $students = $query->get();

        if ($request->report_type === 'cleared') {
            $students = $students->filter(fn($s) => $s->is_cleared);
        }

        $pdf = Pdf::loadView('admin.reports.pdf', [
            'students' => $students,
            'reportType' => $request->report_type,
            'course' => $request->course,
            'generatedAt' => now(),
            'generatedBy' => auth()->user()->name,
        ]);

        $filename = 'CES_Report_' . strtoupper($request->report_type) . '_' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    public function allRecords(Request $request)
    {
        $query = ServiceRecord::with('user', 'verifier');

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                    ->orWhere('student_id', 'like', "%{$request->search}%");
            });
        }

        $records = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.all-records', compact('records'));
    }
}
