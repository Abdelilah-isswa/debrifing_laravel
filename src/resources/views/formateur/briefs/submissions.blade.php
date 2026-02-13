@extends('layouts.app')

@section('title', 'Brief Submissions')

@section('content')
<h1 class="text-2xl font-bold mb-4">Submitted Briefs</h1>

@forelse($briefs as $brief)
    <div class="bg-white p-4 rounded-xl shadow mb-4">
        <h2 class="font-bold text-lg mb-2">{{ $brief->title }}</h2>
        <p class="text-gray-500 mb-2">Class: {{ $brief->sprint->classe->nom }} | Sprint: {{ $brief->sprint->nom }}</p>

        @if($brief->submissions->isEmpty())
            <p class="text-gray-500">No submissions yet.</p>
        @else
            <table class="w-full border mt-2">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-2 border">Student</th>
                        <th class="p-2 border">Message</th>
                        <th class="p-2 border">URL</th>
                        <th class="p-2 border">Status</th>
                        <th class="p-2 border">Grade</th>
                        <th class="p-2 border">Feedback</th>
                        <th class="p-2 border">Actions</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($brief->submissions as $submission)
                        <tr>
                            <td class="p-2 border">{{ $submission->student->firstname }} {{ $submission->student->lastname }}</td>
                            <td class="p-2 border">{{ $submission->message }}</td>
                            <td class="p-2 border">
                                @if($submission->url)
                                <a href="{{ $submission->url }}" target="_blank" class="text-blue-600 hover:underline">View</a>
                                @endif
                            </td>
                            <td class="p-2 border">{{ ucfirst($submission->status) }}</td>
<td class="p-2 border">
    @forelse($submission->competences as $comp)
        <strong>{{ $comp->libelle }}:</strong> {{ $comp->pivot->level ?? '-' }}<br>
    @empty
        -
    @endforelse
</td>
                            <td class="p-2 border">{{ $submission->feedback ?? '-' }}</td>
                            <td class="p-2 border text-center">
    <a
        href="{{ route('briefs.submissions.grade', $submission) }}"
        class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition text-sm"
    >
        Grade
    </a>
</td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@empty
    <p class="text-gray-500">No briefs created yet.</p>
@endforelse
@endsection
