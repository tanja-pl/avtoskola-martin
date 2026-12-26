<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ExamAttempt;
use App\Support\Theory\TheoryCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EtestController extends Controller
{
    public function show(Request $request, TheoryCatalog $catalog): View
    {
        $student = $request->user();

        return view('student.etest', [
            'student' => $student,
            'categories' => $catalog->categories(),
            'availableCounts' => $catalog->availableCounts(),
            'combinationsByCategory' => $catalog->combinationsByCategory(),
            'inProgress' => $student->examAttempts()
                ->where('status', ExamAttempt::STATUS_IN_PROGRESS)
                ->latest('id')
                ->first(),
            'durationMinutes' => (int) config('theory.duration_minutes'),
            'passPercent' => (int) config('theory.pass_percent'),
            'bankReady' => array_sum($catalog->availableCounts()) > 0,
        ]);
    }
}
