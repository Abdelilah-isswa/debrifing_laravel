<?php
namespace App\Http\Controllers;

use App\Models\Competence;
use Illuminate\Http\Request;

class CompetenceController extends Controller
{
    public function index()
    {
        if (!auth()->user()->isAdmin()) abort(403);

        $competences = Competence::all();
        return view('admin.competences.index', compact('competences'));
    }

    public function create()
    {
        if (!auth()->user()->isAdmin()) abort(403);

        return view('admin.competences.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()->isAdmin()) abort(403);

        $validated = $request->validate([
            'code'        => 'required|string|max:50|unique:competences,code',
            'libelle'     => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Competence::create($validated);

        return redirect()
            ->route('competences.index')
            ->with('success', 'Competence created successfully');
    }
    public function edit(Competence $competence)
{
    if (!auth()->user()->isAdmin()) abort(403);

    return view('admin.competences.edit', compact('competence'));
}
public function update(Request $request, Competence $competence)
{
    if (!auth()->user()->isAdmin()) abort(403);

    $validated = $request->validate([
        'code'        => 'required|string|max:50|unique:competences,code,' . $competence->id,
        'libelle'     => 'required|string|max:255',
        'description' => 'nullable|string',
    ]);

    $competence->update($validated);

    return redirect()
        ->route('competences.index')
        ->with('success', 'Competence updated successfully');
}
public function destroy(Competence $competence)
{
    if (!auth()->user()->isAdmin()) abort(403);

    $competence->delete();

    return redirect()
        ->route('competences.index')
        ->with('success', 'Competence deleted successfully');
}
}
