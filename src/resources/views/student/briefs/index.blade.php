@extends('layouts.app')

@section('title', 'My Briefs')

@section('content')
<div class="space-y-6">

    {{-- Page title --}}
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">My Briefs</h1>
    </div>

    {{-- Table container --}}
    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100 text-gray-700 uppercase text-sm">
                <tr>
                    <th class="p-3 text-left">Title</th>
                    <th class="p-3 text-left">Class</th>
                    <th class="p-3 text-left">Sprint</th>
                    <th class="p-3 text-left">Formateur</th>
                    <th class="p-3 text-left">Type</th>
                    <th class="p-3 text-left">Status</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($briefs as $brief)
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-3 font-medium text-gray-800">
                        {{ $brief->title }}
                    </td>

                    <td class="p-3">
                        {{ $brief->sprint->classe->nom }}
                    </td>

                    <td class="p-3">
                        {{ $brief->sprint->nom }}
                    </td>

                    <td class="p-3">
                        {{ $brief->formateur->firstname }}
                        {{ $brief->formateur->lastname }}
                    </td>

                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-xs font-semibold
                                {{ $brief->type === 'group' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ ucfirst($brief->type) }}
                        </span>
                    </td>

                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-xs font-semibold
                                {{ $brief->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                            {{ ucfirst($brief->status) }}
                        </span>
                    </td>
                    <td class="p-3">
                        <a href="{{ route('student.briefs.show', $brief->id) }}"
                            class="text-blue-600 hover:underline font-semibold">
                            View
                        </a>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-6 text-center text-gray-500">
                        No briefs assigned yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection