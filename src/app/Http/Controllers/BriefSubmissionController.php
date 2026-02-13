<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Brief;
use App\Models\BriefSubmission;
use Illuminate\Http\Request;

class BriefSubmissionController extends Controller
{
    /**
     * List submissions for briefs owned by the formateur
     */
public function index()
{
    $briefs = Brief::where('formateur_id', auth()->id())
        ->with([
            'sprint.classe',
            'submissions' => function ($q) {
                $q->with('student');
            }
        ])
        ->get();

    return view('formateur.briefs.submissions', compact('briefs'));
}


    /**
     * Show grading page
     */
    public function gradeSubmission(BriefSubmission $submission)
    {
        // Security: only owner formateur can grade
        abort_if(
            $submission->brief->formateur_id !== auth()->id(),
            403
        );

        $competences = $submission->brief->competences;

        return view(
            'formateur.briefs.grade',
            compact('submission', 'competences')
        );
    }

    /**
     * Save grades
     */
public function updateGrades(Request $request, BriefSubmission $submission)
{
    $validated = $request->validate([
        'status' => 'required|in:submitted,reviewed',
        'levels' => 'required|array',
        'levels.*' => 'nullable|integer|min:0|max:100',
        'feedback' => 'nullable|string',
    ]);

    $submission->grade($validated['levels'], $validated['feedback'] ?? null, $validated['status'], auth()->user());

    return redirect()->route('briefs.submissions')->with('success', 'Submission graded successfully.');
}

}
