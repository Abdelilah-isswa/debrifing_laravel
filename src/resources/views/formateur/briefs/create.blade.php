@extends('layouts.app')

@section('title', 'Create Brief')

@section('content')
<div class="bg-white shadow-md rounded-xl p-6">

    <h1 class="text-2xl font-bold mb-6">Create Brief</h1>

    <form method="POST" action="{{ route('briefs.store') }}" class="space-y-4">
        @csrf

        {{-- Class --}}
        <div>
            <label class="block font-semibold mb-1">Class</label>
            <select id="classSelect"
                class="border rounded p-2 w-full">
                <option value="">Select class</option>
                @foreach($classes as $classe)
                <option value="{{ $classe->id }}">
                    {{ $classe->nom }}
                </option>
                @endforeach
            </select>
        </div>

        {{-- Sprint --}}
        <div>
            <label class="block font-semibold mb-1">Sprint</label>
            <select name="sprint_id"
                id="sprintSelect"
                class="border rounded p-2 w-full"
                required>
                <option value="">Select sprint</option>

                @foreach($classes as $classe)
                @foreach($classe->sprints as $sprint)
                <option value="{{ $sprint->id }}"
                    data-class="{{ $classe->id }}"
                    hidden>
                    {{ $sprint->nom }} ({{ $classe->nom }})
                </option>
                @endforeach
                @endforeach
            </select>
        </div>

        {{-- Title --}}
        <div>
            <label class="block font-semibold mb-1">Title</label>
            <input name="title"
                class="border rounded p-2 w-full"
                required>
        </div>

        {{-- Description --}}
        <div>
            <label class="block font-semibold mb-1">Description</label>
            <textarea name="description"
                class="border rounded p-2 w-full"
                rows="4"
                required></textarea>
        </div>

        {{-- Estimated Time --}}
        <div>
            <label class="block font-semibold mb-1">
                Estimated Time (hours)
            </label>
            <input type="number"
                name="estimated_time"
                class="border rounded p-2 w-full"
                required>
        </div>
        {{-- Competences --}}
        <div>
            <label class="block font-semibold mb-1">Competences</label>
            <div class="flex flex-col gap-1">
                @foreach($competences as $competence)
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox"
                        name="competences[]"
                        value="{{ $competence->id }}"
                        class="rounded border-gray-300">
                    {{ $competence->libelle }} ({{ $competence->code }})
                </label>
                @endforeach
            </div>
        </div>

        {{-- Type --}}
        <div>
            <label class="block font-semibold mb-1">Type</label>
            <select name="type"
                class="border rounded p-2 w-full">
                <option value="individual">Individual</option>
                <option value="group">Group</option>
            </select>
        </div>

        {{-- Actions --}}
        <div class="flex gap-3 pt-4">
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Create Brief
            </button>

            <a href="{{ route('briefs.index') }}"
                class="bg-gray-300 hover:bg-gray-400 px-4 py-2 rounded">
                Cancel
            </a>
        </div>

    </form>
</div>

{{-- Inline JS (safe in Blade) --}}
<script>
    document.getElementById('classSelect').addEventListener('change', function() {
        const classId = this.value;

        document.querySelectorAll('#sprintSelect option').forEach(option => {
            if (!option.dataset.class) return;
            option.hidden = option.dataset.class !== classId;
        });

        document.getElementById('sprintSelect').value = '';
    });
</script>
@endsection