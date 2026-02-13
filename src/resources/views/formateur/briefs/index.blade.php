@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">My Briefs</h1>

<a href="{{ route('briefs.create') }}"
   class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 mb-4 inline-block">
    Create Brief
</a>

<div class="overflow-x-auto">
    <table class="min-w-full border border-gray-300">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2 border">Title</th>
                <th class="p-2 border">Class</th>
                <th class="p-2 border">Sprint</th>
                <th class="p-2 border">Type</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($briefs as $brief)
                <tr class="hover:bg-gray-50">
                    <td class="p-2 border">{{ $brief->title }}</td>
                    <td class="p-2 border">{{ $brief->sprint->classe->nom }}</td>
                    <td class="p-2 border">{{ $brief->sprint->nom }}</td>
                    <td class="p-2 border capitalize">{{ $brief->type }}</td>
                    <td class="p-2 border capitalize">{{ $brief->status }}</td>
                    <td class="p-2 border flex gap-2">
                        {{-- Edit --}}
                        <a href="{{ route('briefs.edit', $brief->id) }}"
                           class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                           Edit
                        </a>

                        {{-- Delete --}}
                        <form action="{{ route('briefs.destroy', $brief->id) }}" method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this brief?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center p-4">No briefs found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
