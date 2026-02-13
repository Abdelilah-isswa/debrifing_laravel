@extends('layouts.app')

@section('title', 'Competences')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-gray-800">Competences</h1>
    <a href="{{ route('competences.create') }}"
       class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded transition">
       Create Competence
    </a>
</div>

@if($competences->isEmpty())
    <p class="text-gray-500">No competences found.</p>
@else
    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-200 shadow-sm">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-2 border text-left">Code</th>
                    <th class="p-2 border text-left">Libellé</th>
                    <th class="p-2 border text-left">Description</th>
                    <th class="p-2 border text-left">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($competences as $competence)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-2 border">{{ $competence->code }}</td>
                        <td class="p-2 border">{{ $competence->libelle }}</td>
                        <td class="p-2 border">{{ $competence->description }}</td>
                        <td class="p-2 border">
                            <div class="flex gap-2">
                                {{-- Edit --}}
                                <a href="{{ route('competences.edit', $competence->id) }}"
                                   class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded transition">
                                   Edit
                                </a>

                                {{-- Delete --}}
                                <form action="{{ route('competences.destroy', $competence->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this competence?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
