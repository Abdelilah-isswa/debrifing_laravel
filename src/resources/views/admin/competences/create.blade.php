<!DOCTYPE html>
<html>
<head>
    <title>Create Competence</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

    <h1 class="text-2xl font-bold mb-6">Create Competence</h1>

    <form action="{{ route('competences.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block font-semibold">Code</label>
            <input type="text" name="code" class="w-full border rounded-lg px-3 py-2" required>
        </div>

        <div>
            <label class="block font-semibold">Libellé</label>
            <input type="text" name="libelle" class="w-full border rounded-lg px-3 py-2" required>
        </div>

        <div>
            <label class="block font-semibold">Description</label>
            <textarea name="description" class="w-full border rounded-lg px-3 py-2"></textarea>
        </div>

        <div class="flex gap-4">
            <button class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                Save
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
