<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brief;

class StudentBriefController extends Controller
{
    public function index()
    {
        $student = auth()->user();

        if (!$student->isApprenant()) {
            abort(403);
        }

       
        $briefs = Brief::whereHas('sprint.classe.students', function ($q) use ($student) {
            $q->where('users.id', $student->id);
        })
        ->with('sprint.classe', 'formateur')
        ->get();
           
        return view('student.briefs.index', compact('briefs'));
    }
        public function show(Brief $brief)
    {
        
        if (!auth()->user()->isApprenant()) {
            abort(403);
        }
        $submission = $brief->submissions()
        ->where('student_id', auth()->id())
        ->first();
        $studentClasses = auth()->user()->classes->pluck('id');

        if (! $studentClasses->contains($brief->sprint->class_id)) {
            abort(403);
        }

        $brief->load([
            'sprint.classe',
            'formateur',
            'competences'
        ]);

        return view('student.briefs.show', compact('brief','submission'));
    }
}








