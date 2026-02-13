<?php
namespace App\Http\Controllers;

use App\Models\Classe;
use Illuminate\Http\Request;
use App\Models\User;

class ClasseController extends Controller
{
    public function index()
    {
        if (!auth()->user()->isAdmin()) abort(403);

        $classes = Classe::all();
        return view('admin.classes.index', compact('classes'));
    }

  public function create()
{
    if (!auth()->user()->isAdmin()) abort(403);

   $students = User::where('role', 'Apprenant')
        ->whereDoesntHave('classesAsStudent')
        ->get();
    $formateurs = User::where('role', 'Formateur')
        ->whereDoesntHave('classesAsFormateur')
        ->get();

    return view('admin.classes.create', compact('students', 'formateurs'));
}



public function store(Request $request)
{
    if (!auth()->user()->isAdmin()) abort(403);

    $request->validate([
        'nom' => 'required|string|unique:classes,nom',
        'start_date' => 'required|date',
        'end_date' => 'nullable|date|after_or_equal:start_date',
        'students' => 'array',
        'formateurs' => 'array',
    ]);

    $classe = Classe::create([
        'nom' => $request->nom,
        'start_date' => $request->start_date,
        'end_date' => $request->end_date,
    ]);

    // Attach students
    if ($request->filled('students')) {
        $classe->students()->attach($request->students);
    }

    // Attach formateurs
    if ($request->filled('formateurs')) {
        $classe->formateurs()->attach($request->formateurs);
    }

    return redirect()->route('classes.index')
        ->with('success', 'Classe created with students and formateurs');
}
//edit the classe
 public function edit(Classe $classe)
    {
        if (!auth()->user()->isAdmin()) abort(403);

        $students = User::where('role', 'Apprenant')->get();
        $formateurs = User::where('role', 'Formateur')->get();

        return view('admin.classes.edit', compact('classe', 'students', 'formateurs'));
    }

    public function update(Request $request, Classe $classe)
    {
        if (!auth()->user()->isAdmin()) abort(403);

        $validated = $request->validate([
            'nom'        => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
            'students'   => 'array',
            'formateurs' => 'array',
        ]);

        $classe->update([
            'nom'        => $validated['nom'],
            'start_date' => $validated['start_date'],
            'end_date'   => $validated['end_date'] ?? null,
        ]);

        $classe->students()->sync($validated['students'] ?? []);
        $classe->formateurs()->sync($validated['formateurs'] ?? []);

        return redirect()->route('classes.index')
                         ->with('success', 'Classe updated successfully');
    }

        public function destroy(Classe $classe)
    {
        if (!auth()->user()->isAdmin()) abort(403);

        $classe->delete();

        return redirect()->route('classes.index')
                         ->with('success', 'Classe deleted successfully');
    }

}
