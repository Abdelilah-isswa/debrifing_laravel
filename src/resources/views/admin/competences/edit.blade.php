<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Competence</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

    <h1 class="text-2xl font-bold mb-6">Edit Competence</h1>

    <form action="{{ route('competences.update', $competence->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        {{-- Code --}}
        <div>
            <label class="block font-semibold mb-1">Code</label>
            <input type="text"
                   name="code"
                   value="{{ old('code', $competence->code) }}"
                   class="w-full border rounded-lg px-3 py-2"
                   required>
        </div>

        {{-- Libellé --}}
        <div>
            <label class="block font-semibold mb-1">Libellé</label>
            <input type="text"
                   name="libelle"
                   value="{{ old('libelle', $competence->libelle) }}"
                   class="w-full border rounded-lg px-3 py-2"
                   required>
        </div>

        {{-- Description --}}
        <div>
            <label class="block font-semibold mb-1">Description</label>
            <textarea name="description" class="w-full border rounded-lg px-3 py-2">{{ old('description', $competence->description) }}</textarea>
        </div>

        {{-- Buttons --}}
        <div class="flex gap-4">
            <button type="submit"
                    class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                Update Competence
            </button>

            <a href="{{ route('competences.index') }}"
               class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500">
                Cancel
            </a>
        </div>
    </form>
</div>

</body>
</html>
