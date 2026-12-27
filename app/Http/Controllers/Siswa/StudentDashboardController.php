<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\LearningVideo;
use App\Models\Subject;
use App\Models\TaskSubmission;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $student = $user->student;

        $subjects = Subject::with('user')->latest()->take(3)->get();
        $totalSubjects = Subject::count();
        $totalTasks = Assignment::count();
        $submittedTasks = TaskSubmission::where('user_id', $user->id)->count();
        $totalVideos = LearningVideo::count();

        return view('siswa.dashboard', compact(
            'user',
            'student',
            'subjects',
            'totalSubjects',
            'totalTasks',
            'submittedTasks',
            'totalVideos'
        ));
    }
}
