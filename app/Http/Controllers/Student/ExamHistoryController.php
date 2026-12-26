<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ExamAttempt;
use App\Support\Theory\TheoryCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamHistoryController extends Controller
{
    public function index(Request $request, TheoryCatalog $catalog): View
    {
        $attempts = $request->user()
            ->examAttempts()
            ->where('status', ExamAttempt::STATUS_SUBMITTED)
            ->latest('submitted_at')
            ->latest('id')
            ->paginate(12);

        return view('student.history', [
            'attempts' => $attempts,
            'catalog' => $catalog,
        ]);
    }
}
