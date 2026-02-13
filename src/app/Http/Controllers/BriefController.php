<?php
namespace App\Http\Controllers;
use App\Models\Classe;
use App\Models\Brief;
use Illuminate\Http\Request;
use App\Models\Competence;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class BriefController extends Controller
{
    public function index()
    {
        if (!auth()->user()->isFormateur()) abort(403);

        $briefs = Brief::where('formateur_id', auth()->id())
            ->with('sprint.classe')
            ->get();
            $user = User::find(1);
            Auth::login($user);
       echo Auth::id();
        return view('formateur.briefs.index', compact('briefs'));
    }

public function create()
{
    if (!auth()->user()->isFormateur()) abort(403);

    $classes = Classe::whereHas('formateurs', function ($q) {
        $q->where('users.id', auth()->id());
    })->with('sprints')->get();

  $competences =  Competence::query()->get();; 

    return view('formateur.briefs.create', compact('classes', 'competences'));
}

public function store(Request $request)
{
    if (!auth()->user()->isFormateur()) abort(403);

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'sprint_id' => 'required|exists:sprints,id',
        'estimated_time' => 'required|integer|min:1',
        'type' => 'required|in:individual,group',
        'competences' => 'array|exists:competences,id', // validate competences
    ]);

    $brief = Brief::create([
        'title' => $validated['title'],
        'description' => $validated['description'],
        'sprint_id' => $validated['sprint_id'],
        'formateur_id' => auth()->id(),
        'estimated_time' => $validated['estimated_time'],
        'type' => $validated['type'],
    ]);

    // attach selected competences
    if (!empty($validated['competences'])) {
        $brief->competences()->attach($validated['competences']);
    }

    return redirect()->route('briefs.index')->with('success', 'Brief created successfully.');
}


public function edit(Brief $brief)
{
    if (!auth()->user()->isFormateur()) abort(403);
    if ($brief->formateur_id !== auth()->id()) abort(403);

    $classes = Classe::whereHas('formateurs', function($q) {
        $q->where('users.id', auth()->id());
    })->with('sprints')->get();

    $competences = Competence::query()->get();

    return view('formateur.briefs.edit', compact('brief', 'classes', 'competences'));
}

public function update(Request $request, Brief $brief)
{
    if (!auth()->user()->isFormateur()) abort(403);

    if ($brief->formateur_id !== auth()->id()) abort(403);

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'sprint_id' => 'required|exists:sprints,id',
        'estimated_time' => 'required|integer|min:1',
        'type' => 'required|in:individual,group',
        'competences' => 'array|exists:competences,id',
    ]);

    $brief->update([
        'title' => $validated['title'],
        'description' => $validated['description'],
        'sprint_id' => $validated['sprint_id'],
        'estimated_time' => $validated['estimated_time'],
        'type' => $validated['type'],
    ]);

    
    $brief->competences()->sync($validated['competences'] ?? []);

    return redirect()->route('briefs.index')->with('success', 'Brief updated successfully.');
}

public function submissions()
{
    if (!auth()->user()->isFormateur()) {
        abort(403);
    }

    $briefs = Brief::where('formateur_id', auth()->id())
        ->with('submissions.student', 'sprint.classe')
        ->get();

    return view('formateur.briefs.submissions', compact('briefs'));
}
public function destroy(Brief $brief)
{
    if ($brief->formateur_id !== auth()->id()) abort(403);

    $brief->delete();

    return redirect()->route('briefs.index')->with('success', 'Brief deleted successfully');
}





}
