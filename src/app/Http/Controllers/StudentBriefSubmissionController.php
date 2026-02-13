<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brief;
use App\Models\BriefSubmission;

class StudentBriefSubmissionController extends Controller
{



    public function store(Request $request, Brief $brief)
    {
        if (!auth()->user()->isApprenant()) abort(403);

        $validated = $request->validate([
            'message' => 'required|string',
            'url' => 'required|url',
        ]);

        BriefSubmission::updateOrCreate(
            [
                'brief_id' => $brief->id,
                'student_id' => auth()->id(),
            ],
            [
                'message' => $validated['message'],
                'url' => $validated['url'],
            ]
        );

        return redirect()
            ->route('student.briefs.show', $brief)
            ->with('success', 'Submission sent successfully.');
    }


}