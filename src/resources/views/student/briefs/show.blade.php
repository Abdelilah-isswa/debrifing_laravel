@extends('layouts.app')

@section('title', 'Brief Details')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-800">
            {{ $brief->title }}
        </h1>

        <a href="{{ route('student.briefs.index') }}"
           class="text-blue-600 hover:underline">
            ← Back to briefs
        </a>
    </div>

    {{-- Meta info --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-white p-6 rounded-xl shadow">
        <div>
            <p class="text-gray-500 text-sm">Class</p>
            <p class="font-semibold">{{ $brief->sprint->classe->nom }}</p>
        </div>

        <div>
            <p class="text-gray-500 text-sm">Sprint</p>
            <p class="font-semibold">{{ $brief->sprint->nom }}</p>
        </div>

        <div>
            <p class="text-gray-500 text-sm">Formateur</p>
            <p class="font-semibold">
                {{ $brief->formateur->firstname }}
                {{ $brief->formateur->lastname }}
            </p>
        </div>

        <div>
            <p class="text-gray-500 text-sm">Estimated Time</p>
            <p class="font-semibold">{{ $brief->estimated_time }} hours</p>
        </div>

        <div>
            <p class="text-gray-500 text-sm">Type</p>
            <span class="inline-block px-3 py-1 text-sm rounded
                {{ $brief->type === 'group' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                {{ ucfirst($brief->type) }}
            </span>
        </div>

        <div>
            <p class="text-gray-500 text-sm">Status</p>
            <span class="inline-block px-3 py-1 text-sm rounded
                {{ $brief->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                {{ ucfirst($brief->status) }}
            </span>
        </div>
    </div>

    {{-- Description --}}
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-lg font-bold mb-2">Description</h2>
        <p class="text-gray-700 leading-relaxed">
            {{ $brief->description }}
        </p>
    </div>

    {{-- Competences --}}
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-lg font-bold mb-4">Competences</h2>

        @if($brief->competences->isEmpty())
            <p class="text-gray-500">No competences assigned.</p>
        @else
            <ul class="list-disc list-inside space-y-1">
                @foreach($brief->competences as $competence)
                    <li>
                        <strong>{{ $competence->code }}</strong> –
                        {{ $competence->libelle }}
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    {{-- Submission --}}
    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-lg font-bold mb-4">Your Submission</h2>

        @if($submission)
            <div class="bg-green-100 border border-green-300 p-4 rounded">
                <p class="font-semibold text-green-800">
                    ✅ You have already submitted this brief
                </p>

                <p class="mt-2">
                    <strong>Message:</strong><br>
                    {{ $submission->message }}
                </p>

                @if($submission->url)
                    <p class="mt-2">
                        <strong>URL:</strong>
                        <a href="{{ $submission->url }}"
                           target="_blank"
                           class="text-blue-600 underline">
                            {{ $submission->url }}
                        </a>
                    </p>
                @endif
            </div>
        @else
            <form method="POST"
                  action="{{ route('student.briefs.submit', $brief) }}"
                  class="space-y-4">
                @csrf

                <div>
                    <label class="block font-medium mb-1">Message</label>
                    <textarea name="message"
                              rows="4"
                              class="w-full border rounded-lg px-3 py-2"
                              required></textarea>
                </div>

                <div>
                    <label class="block font-medium mb-1">Project URL</label>
                    <input type="url"
                           name="url"
                           class="w-full border rounded-lg px-3 py-2"
                           placeholder="https://github.com/username/project">
                </div>

                <button class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                    Submit Solution
                </button>
            </form>
        @endif
    </div>

</div>
@endsection
