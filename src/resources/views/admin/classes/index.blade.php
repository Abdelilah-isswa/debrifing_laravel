@extends('layouts.app')

@section('title', 'Classes')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <h1 class="text-2xl font-bold text-gray-800">Classes</h1>
    <a href="{{ route('classes.create') }}"
       class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded transition">
       Create New Classe
    </a>
</div>

@if($classes->isEmpty())
    <p class="text-gray-500">No classes found.</p>
@else
    <ul class="space-y-3">
        @foreach($classes as $classe)
            <li class="flex flex-col md:flex-row md:justify-between md:items-center bg-gray-100 p-4 rounded shadow-sm hover:shadow-md transition">
                
                <div class="mb-2 md:mb-0">
                    <strong class="text-gray-800 text-lg">{{ $classe->nom }}</strong>
                    <br>
                    <small class="text-gray-600">
                        {{ \Carbon\Carbon::parse($classe->start_date)->format('d-m-Y') }}
                        @if($classe->end_date)
                            - {{ \Carbon\Carbon::parse($classe->end_date)->format('d-m-Y') }}
                        @endif
                    </small>
                </div>

                <div class="flex gap-2">
                    {{-- Edit --}}
                    <a href="{{ route('classes.edit', $classe->id) }}"
                       class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded transition">
                       Edit
                    </a>

                    {{-- Delete --}}
                    <form action="{{ route('classes.destroy', $classe->id) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this class?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded transition">
                            Delete
                        </button>
                    </form>
                </div>

            </li>
        @endforeach
    </ul>
@endif
@endsection
