@extends('layouts.app')

@section('title', 'Grade Submission')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-xl shadow space-y-6">
    <h1 class="text-2xl font-bold">Grade Submission</h1>

    <p><strong>Student:</strong> {{ $submission->student->firstname }} {{ $submission->student->lastname }}</p>
    <p><strong>Brief:</strong> {{ $submission->brief->title }}</p>

    <form action="{{ route('briefs.submissions.update', $submission) }}" method="POST" class="space-y-4">
        @csrf

        {{-- Status --}}
        <div>
            <label class="block font-semibold mb-1">Status</label>
            <select name="status" class="border px-3 py-2 rounded w-full">
                <option value="submitted" {{ $submission->status === 'submitted' ? 'selected' : '' }}>Submitted</option>
                <option value="reviewed" {{ $submission->status === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
            </select>
        </div>





        {{-- Competence Grades --}}
@foreach($competences as $competence)
    @php
        $level = $submission->competences->where('id', $competence->id)->first()?->pivot->level;
    @endphp
    <div class="flex items-center gap-4">
        <label class="flex-1">{{ $competence->libelle }} ({{ $competence->code }})</label>
        <select name="levels[{{ $competence->id }}]" class="border px-2 py-1 rounded w-24">
            <option value="">--</option>
            @for($i = 1; $i <= 3; $i++)
                <option value="{{ $i }}" {{ $level == $i ? 'selected' : '' }}>{{ $i }}</option>
            @endfor
        </select>
    </div>
@endforeach



        {{-- Feedback --}}
        <div>
            <label class="block font-semibold mb-1">Feedback</label>
            <textarea name="feedback" class="w-full border rounded px-3 py-2" rows="4">{{ $submission->feedback }}</textarea>
        </div>

        {{-- Submit --}}
        <button type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Save Grades
        </button>
    </form>
</div>
@endsection

