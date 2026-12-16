
<x-layouts.app title="Edit Course">

    <div class="w-full max-w-2xl mx-auto px-4 py-8">

        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Edit Course
        </h1>

        <form
            action="{{ route('courses.update', $course) }}"
            method="POST"
            class="bg-white border border-gray-200 rounded-lg shadow-sm p-6 space-y-5"
        >
            @csrf
            @method('PUT')

            <x-courses.form :course="$course" />
            <div class="flex flex-wrap gap-3">

                <button
                    type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 cursor-pointer"
                >
                    Update Course
                </button>

                <a
                    href="{{ route('courses.index') }}"
                    class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
</x-layouts.app>