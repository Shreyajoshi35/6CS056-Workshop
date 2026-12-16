<x-layouts.app title="Edit Student">

    <div class="w-full max-w-2xl mx-auto px-4 py-8">

        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Edit Student
        </h1>

        <form
            action="{{ route('students.update', $student) }}"
            method="POST"
            class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 space-y-5"
        >
            @csrf
            @method('PUT')

            <x-students.form :student="$student" />

            <div class="flex flex-wrap gap-3">

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 cursor-pointer"
                >
                    Update Student
                </button>

                <a
                    href="{{ route('students.index') }}"
                    class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>