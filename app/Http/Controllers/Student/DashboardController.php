<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ExamAttempt;
use App\Support\Theory\TheoryCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function show(Request $request, TheoryCatalog $catalog): View
    {
        $student = $request->user();

        $attempts = $student->examAttempts()
            ->where('status', ExamAttempt::STATUS_SUBMITTED)
            ->latest('submitted_at')
            ->latest('id')
            ->get();

        $inProgress = $student->examAttempts()
            ->where('status', ExamAttempt::STATUS_IN_PROGRESS)
            ->latest('id')
            ->first();

        return view('student.dashboard', [
            'student' => $student,
            'categories' => $catalog->categories(),
            'availableCounts' => $catalog->availableCounts(),
            'completedCount' => $attempts->count(),
            'passedCount' => $attempts->where('passed', true)->count(),
            'latestAttempt' => $attempts->first(),
            'recentAttempts' => $attempts->take(5),
            'inProgress' => $inProgress,
            'durationMinutes' => (int) config('theory.duration_minutes'),
            'passPercent' => (int) config('theory.pass_percent'),
        ]);
    }
}
