<!DOCTYPE html>
<html>
<head>
    <title>Create Sprint</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

    <h1 class="text-2xl font-bold mb-6">Create Sprint</h1>

    <form action="{{ route('sprints.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block font-semibold">Sprint Name</label>
            <input type="text" name="nom" class="w-full border rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block font-semibold">Description</label>
            <textarea name="description" class="w-full border rounded px-3 py-2"></textarea>
        </div>

        <div>
            <label class="block font-semibold">Duration (days)</label>
            <input type="number" name="duree" class="w-full border rounded px-3 py-2" min="1" required>
        </div>

        <div>
            <label class="block font-semibold">Order Chronologique</label>
            <input type="number" name="order_chronologique" class="w-full border rounded px-3 py-2" min="1" required>
        </div>

        <div>
            <label class="block font-semibold">Class</label>
            <select name="class_id" class="w-full border rounded px-3 py-2" required>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}">{{ $classe->nom }}</option>
                @endforeach
            </select>
        </div>

    {{-- Start Date --}}
<div>
    <label class="block font-semibold mb-1">Start Date</label>
    <input type="date" name="start_date" value="{{ old('start_date', $sprint->start_date ?? '') }}"
           class="w-full border rounded px-3 py-2" required>

    @error('start_date')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

{{-- End Date --}}
<div>
    <label class="block font-semibold mb-1">End Date</label>
    <input type="date" name="end_date" value="{{ old('end_date', $sprint->end_date ?? '') }}"
           class="w-full border rounded px-3 py-2" required>

    @error('end_date')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

        
        <div class="flex gap-4">
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                Create Sprint
            </button>
            <a href="{{ route('sprints.index') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
                Cancel
            </a>
        </div>
    </form>
</div>
</body>
</html>
