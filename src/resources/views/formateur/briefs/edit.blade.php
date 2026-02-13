@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Brief</h1>

<a href="{{ route('briefs.index') }}" class="text-blue-500 underline mb-4 inline-block">
    ← Back to My Briefs
</a>

<form method="POST" action="{{ route('briefs.update', $brief->id) }}" class="space-y-4">
    @csrf
    @method('PUT')

    {{-- Class --}}
    <div>
        <label class="block font-semibold">Class</label>
        <select id="classSelect" class="border p-2 w-full">
            <option value="">Select class</option>
            @foreach($classes as $classe)
                <option value="{{ $classe->id }}" {{ $brief->sprint->classe->id == $classe->id ? 'selected' : '' }}>
                    {{ $classe->nom }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Sprint --}}
    <div>
        <label class="block font-semibold">Sprint</label>
        <select name="sprint_id" id="sprintSelect" class="border p-2 w-full" required>
            <option value="">Select sprint</option>
            @foreach($classes as $classe)
                @foreach($classe->sprints as $sprint)
                    <option value="{{ $sprint->id }}"
                        data-class="{{ $classe->id }}"
                        {{ $brief->sprint->id == $sprint->id ? 'selected' : '' }}>
                        {{ $sprint->nom }} ({{ $classe->nom }})
                    </option>
                @endforeach
            @endforeach
        </select>
    </div>

    {{-- Title --}}
    <div>
        <label class="block font-semibold">Title</label>
        <input name="title" class="border p-2 w-full" required value="{{ old('title', $brief->title) }}">
    </div>

    {{-- Description --}}
    <div>
        <label class="block font-semibold">Description</label>
        <textarea name="description" class="border p-2 w-full" required>{{ old('description', $brief->description) }}</textarea>
    </div>

    {{-- Estimated Time --}}
    <div>
        <label class="block font-semibold">Estimated Time (hours)</label>
        <input type="number" name="estimated_time" class="border p-2 w-full" required
               value="{{ old('estimated_time', $brief->estimated_time) }}">
    </div>

    {{-- Type --}}
    <div>
        <label class="block font-semibold">Type</label>
        <select name="type" class="border p-2 w-full">
            <option value="individual" {{ $brief->type == 'individual' ? 'selected' : '' }}>Individual</option>
            <option value="group" {{ $brief->type == 'group' ? 'selected' : '' }}>Group</option>
        </select>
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
                           {{ $brief->competences->contains($competence->id) ? 'checked' : '' }}
                           class="rounded border-gray-300">
                    {{ $competence->libelle }} ({{ $competence->code }})
                </label>
            @endforeach
        </div>
    </div>

    <button class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        Update Brief
    </button>
</form>

<script>
document.getElementById('classSelect').addEventListener('change', function () {
    const classId = this.value;
    document.querySelectorAll('#sprintSelect option').forEach(opt => {
        opt.hidden = opt.dataset.class && opt.dataset.class !== classId;
    });

    document.getElementById('sprintSelect').value = '';
});
</script>
@endsection
