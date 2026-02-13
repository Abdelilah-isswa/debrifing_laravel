<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Classe</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-4xl mx-auto bg-white p-6 rounded-xl shadow">

    <h1 class="text-2xl font-bold mb-6">Edit Classe</h1>

    <form action="{{ route('classes.update', $classe->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Classe name --}}
        <div class="mb-4">
            <label class="block font-semibold mb-1">Classe Name</label>
            <input type="text"
                   name="nom"
                   value="{{ old('nom', $classe->nom) }}"
                   class="w-full border rounded-lg px-3 py-2"
                   required>
        </div>

        {{-- Start date --}}
        <div class="mb-4">
            <label class="block font-semibold mb-1">Start Date</label>
            <input type="date"
                   name="start_date"
                   value="{{ $classe->start_date->format('Y-m-d') }}"
                   class="w-full border rounded-lg px-3 py-2"
                   required>
        </div>

        {{-- End date --}}
        <div class="mb-6">
            <label class="block font-semibold mb-1">End Date</label>
            <input type="date"
                   name="end_date"
                   value="{{ optional($classe->end_date)->format('Y-m-d') }}"
                   class="w-full border rounded-lg px-3 py-2">
        </div>

        {{-- FORMATEURS --}}
        <div class="mb-6">
            <h2 class="font-bold text-lg mb-2">Formateurs</h2>

            <div class="grid grid-cols-2 gap-2">
                @forelse($formateurs as $formateur)
                    <label class="flex items-center gap-2">
                        <input type="checkbox"
                               name="formateurs[]"
                               value="{{ $formateur->id }}"
                               @checked($classe->formateurs->contains($formateur->id))>
                        {{ $formateur->firstname }} {{ $formateur->lastname }}
                    </label>
                @empty
                    <p class="text-gray-500">No formateurs available</p>
                @endforelse
            </div>
        </div>

        {{-- STUDENTS --}}
        <div class="mb-6">
            <h2 class="font-bold text-lg mb-2">Students</h2>

            <div class="grid grid-cols-3 gap-2 max-h-64 overflow-y-auto border p-3 rounded-lg">
                @forelse($students as $student)
                    <label class="flex items-center gap-2">
                        <input type="checkbox"
                               name="students[]"
                               value="{{ $student->id }}"
                               @checked($classe->students->contains($student->id))>
                        {{ $student->firstname }} {{ $student->lastname }}
                    </label>
                @empty
                    <p class="text-gray-500">No students available</p>
                @endforelse
            </div>
        </div>

        {{-- Buttons --}}
        <div class="flex gap-4">
            <button type="submit"
                    class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                Update Classe
            </button>

            <a href="{{ route('classes.index') }}"
               class="bg-gray-400 text-white px-6 py-2 rounded-lg hover:bg-gray-500">
                Cancel
            </a>
        </div>
    </form>
</div>

</body>
</html>
