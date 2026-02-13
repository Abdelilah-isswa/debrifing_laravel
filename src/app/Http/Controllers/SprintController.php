<?php
namespace App\Http\Controllers;

use App\Models\Sprint;
use App\Models\Classe;
use Illuminate\Http\Request;

class SprintController extends Controller
{
    public function index()
    {
        if (!auth()->user()->isAdmin()) abort(403);

        $sprints = Sprint::with('classe')->get();
        return view('admin.sprints.index', compact('sprints'));
    }

    public function create()
    {
        if (!auth()->user()->isAdmin()) abort(403);

        // Only classes to which admin can assign
        $classes = Classe::all();

        return view('admin.sprints.create', compact('classes'));
    }

public function store(Request $request)
{
    if (!auth()->user()->isAdmin()) abort(403);

    $validated = $request->validate([
        'nom'                 => 'required|string|max:255',
        'description'         => 'nullable|string',
        'duree'               => 'required|integer|min:1',
        'order_chronologique' => 'required|integer|min:1',
        'class_id'            => 'required|exists:classes,id',
        'start_date'          => 'required|date',
        'end_date'            => 'required|date|after_or_equal:start_date',
    ]);

    // Check for overlapping sprints in the same class
    $overlap = Sprint::where('class_id', $validated['class_id'])
        ->where(function ($query) use ($validated) {
            $query->whereBetween('start_date', [$validated['start_date'], $validated['end_date']])
                  ->orWhereBetween('end_date', [$validated['start_date'], $validated['end_date']])
                  ->orWhere(function ($q) use ($validated) {
                      $q->where('start_date', '<=', $validated['start_date'])
                        ->where('end_date', '>=', $validated['end_date']);
                  });
        })
        ->exists();

    if ($overlap) {
        return back()->withErrors(['class_id' => 'This class already has a sprint in this time period'])->withInput();
    }

    Sprint::create($validated);

    return redirect()
        ->route('sprints.index')
        ->with('success', 'Sprint created successfully');
}

    public function edit(Sprint $sprint)
    {
        if (!auth()->user()->isAdmin()) abort(403);

        $classes = Classe::all();
        return view('admin.sprints.edit', compact('sprint', 'classes'));
    }

public function update(Request $request, Sprint $sprint)
{
    if (!auth()->user()->isAdmin()) abort(403);

    $validated = $request->validate([
        'nom'                 => 'required|string|max:255',
        'description'         => 'nullable|string',
        'duree'               => 'required|integer|min:1',
        'order_chronologique' => 'required|integer|min:1',
        'class_id'            => 'required|exists:classes,id',
        'start_date'          => 'required|date',
        'end_date'            => 'required|date|after_or_equal:start_date',
    ]);

    // Check for overlapping sprints in the same class (ignore current sprint)
    $overlap = Sprint::where('class_id', $validated['class_id'])
        ->where('id', '!=', $sprint->id)
        ->where(function ($query) use ($validated) {
            $query->whereBetween('start_date', [$validated['start_date'], $validated['end_date']])
                  ->orWhereBetween('end_date', [$validated['start_date'], $validated['end_date']])
                  ->orWhere(function ($q) use ($validated) {
                      $q->where('start_date', '<=', $validated['start_date'])
                        ->where('end_date', '>=', $validated['end_date']);
                  });
        })
        ->exists();

    if ($overlap) {
    return back()
        ->withErrors(['start_date' => 'This sprint overlaps with an existing sprint in the same class.'])
        ->withInput();
}

    $sprint->update($validated);

    return redirect()
        ->route('sprints.index')
        ->with('success', 'Sprint updated successfully');
}


    public function destroy(Sprint $sprint)
    {
        if (!auth()->user()->isAdmin()) abort(403);

        $sprint->delete();

        return redirect()
            ->route('sprints.index')
            ->with('success', 'Sprint deleted successfully');
    }
}
