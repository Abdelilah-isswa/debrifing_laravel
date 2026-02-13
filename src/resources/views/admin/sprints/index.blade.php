<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sprints</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.2/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-6xl mx-auto bg-white p-6 rounded-xl shadow">

    <h1 class="text-2xl font-bold mb-4">Sprints</h1>

    <a href="{{ route('sprints.create') }}"
       class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 mb-4 inline-block">
       Create Sprint
    </a>

    {{-- Success message --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border">
        <thead>
            <tr class="bg-gray-200">
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Class</th>
                <th class="p-2 border">Start Date</th>
                <th class="p-2 border">End Date</th>
                <th class="p-2 border">Order</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sprints as $sprint)
                <tr>
                    <td class="p-2 border">{{ $sprint->nom }}</td>
                    <td class="p-2 border">{{ $sprint->classe->nom ?? 'N/A' }}</td>
                    <td class="p-2 border">{{ \Carbon\Carbon::parse($sprint->start_date)->format('d-m-Y') }}</td>
                    <td class="p-2 border">{{ \Carbon\Carbon::parse($sprint->end_date)->format('d-m-Y') }}</td>
                    <td class="p-2 border">{{ $sprint->order_chronologique }}</td>
                    <td class="p-2 border">
                        <div class="flex gap-2">
                            {{-- Edit --}}
                            <a href="{{ route('sprints.edit', $sprint->id) }}"
                               class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                                Edit
                            </a>

                            {{-- Delete --}}
                            <form action="{{ route('sprints.destroy', $sprint->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-2 text-center text-gray-500">No sprints found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

</body>
</html>
