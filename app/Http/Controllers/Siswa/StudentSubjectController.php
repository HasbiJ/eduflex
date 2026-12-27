<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Subject;

class StudentSubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::with('user')->latest()->get();
        return view('siswa.subjects.index', compact('subjects'));   
    }

    public function show(Subject $subject)
    {
        $subject->load(['user', 'posts', 'assignments']);
        return view('siswa.subjects.show', compact('subject'));
    }
}