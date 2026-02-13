<div class="max-w-xl mx-auto bg-white shadow-md rounded-xl p-6">
    <h1 class="text-2xl font-bold mb-4">Create Classe</h1>

    <form action="{{ route('classes.store') }}" method="POST">
        @csrf

        <input type="text" name="nom" placeholder="Class name"
               class="w-full mb-3 p-2 border rounded" required>

        <input type="date" name="start_date"
               class="w-full mb-3 p-2 border rounded" required>

        <input type="date" name="end_date"
               class="w-full mb-3 p-2 border rounded">

        {{-- Students --}}
        <h3 class="font-bold mt-4 mb-2">Assign Students</h3>
        @foreach($students as $student)
            <label class="block">
                <input type="checkbox" name="students[]" value="{{ $student->id }}">
                {{ $student->firstname }} {{ $student->lastname }}
            </label>
        @endforeach

        {{-- Formateurs --}}
        <h3 class="font-bold mt-4 mb-2">Assign Formateurs</h3>
        @foreach($formateurs as $formateur)
            <label class="block">
                <input type="checkbox" name="formateurs[]" value="{{ $formateur->id }}">
                {{ $formateur->firstname }} {{ $formateur->lastname }}
            </label>
        @endforeach

        <button type="submit"
                class="mt-4 bg-green-500 text-white px-4 py-2 rounded">
            Create Classe
        </button>
    </form>
</div>
