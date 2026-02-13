@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h1 class="text-2xl font-bold mb-4">
    Welcome, {{ auth()->user()->firstname }}!
</h1>

<p class="mb-4">Email: {{ auth()->user()->email }}</p>

<div class="flex flex-col gap-6 mb-6">

    @if(auth()->user()->isAdmin())

        <div class="bg-blue-200 p-6 rounded-lg mb-6">
            <h2 class="font-bold text-lg mb-4">Admin Panel</h2>

            <div class="flex flex-wrap gap-4">
                <a href="{{ route('classes.index') }}" class="btn bg-blue-500">Manage Classes</a>
                <a href="{{ route('classes.create') }}" class="btn bg-green-500">Create Class</a>
                <a href="{{ route('competences.index') }}" class="btn bg-purple-500">Manage Competences</a>
                <a href="{{ route('competences.create') }}" class="btn bg-indigo-500">Create Competence</a>
                <a href="{{ route('sprints.index') }}" class="btn bg-orange-500">Manage Sprints</a>
                <a href="{{ route('sprints.create') }}" class="btn bg-yellow-500">Create Sprint</a>
            </div>
        </div>

        {{-- Overview --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-yellow-200 p-6 rounded-xl text-center">
                <h2 class="text-xl font-bold">Students</h2>
                <p class="text-3xl font-bold">{{ $studentsCount }}</p>
            </div>

            <div class="bg-green-200 p-6 rounded-xl text-center">
                <h2 class="text-xl font-bold">Formateurs</h2>
                <p class="text-3xl font-bold">{{ $formateursCount }}</p>
            </div>

            <div class="bg-blue-200 p-6 rounded-xl text-center">
                <h2 class="text-xl font-bold">Classes</h2>
                <p class="text-3xl font-bold">{{ $classesCount }}</p>
            </div>
        </div>

    {{-- ================= FORMATEUR ================= --}}
    @elseif(auth()->user()->isFormateur())

        <div class="bg-green-100 p-6 rounded-lg">
            <h2 class="text-lg font-bold mb-4">Formateur Panel</h2>

            <div class="flex gap-4">
                <a href="{{ route('briefs.index') }}" class="btn bg-blue-500">My Briefs</a>
                <a href="{{ route('briefs.create') }}" class="btn bg-green-500">Create Brief</a>
            </div>
        </div>

    {{-- ================= STUDENT ================= --}}
    @elseif(auth()->user()->isApprenant())

        <div class="bg-yellow-200 p-6 rounded-lg">
            <h2 class="font-bold text-lg mb-4">Student Panel</h2>

            <a href="{{ route('student.briefs.index') }}"
               class="btn bg-blue-500">
                My Briefs
            </a>
        </div>

    @endif
</div>

@endsection
