<nav class="bg-white shadow-md">
    <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">

        {{-- Logo / Brand --}}
        <a href="{{ route('dashboard') }}" class="text-xl font-bold text-gray-800">
            DebriefingApp
        </a>

        {{-- Links --}}
        <div class="flex items-center gap-4">

            @auth
            {{-- Admin Links --}}
            @if(auth()->user()->isAdmin())
            <a href="{{ route('classes.index') }}" class="text-gray-700 hover:text-gray-900">Classes</a>
            <a href="{{ route('competences.index') }}" class="text-gray-700 hover:text-gray-900">Competences</a>
            <a href="{{ route('sprints.index') }}" class="text-gray-700 hover:text-gray-900">Sprints</a>
            @endif

            {{-- Formateur Links --}}
            @if(auth()->user()->isFormateur())
            <a href="{{ route('briefs.index') }}" class="text-gray-700 hover:text-gray-900">My Briefs</a>
            <a href="{{ route('briefs.create') }}" class="text-gray-700 hover:text-gray-900">Create Brief</a>

            {{-- New: Submissions --}}
            <a href="{{ route('briefs.submissions') }}" class="text-gray-700 hover:text-gray-900">
                Submissions
            </a>
            @endif

            {{-- Apprenant Links --}}
            @if(auth()->user()->isApprenant())
            <a href="{{ route('student.briefs.index') }}" class="text-gray-700 hover:text-gray-900">My Briefs</a>
            @endif
            @endauth

        </div>

        {{-- Logout --}}
        @auth
        <form action="{{ route('logout') }}" method="POST" class="ml-4">
            @csrf
            <button type="submit"
                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition">
                Logout
            </button>
        </form>
        @endauth
    </div>
</nav>