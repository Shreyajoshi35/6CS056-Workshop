<x-layouts.app title="Course Details">

    <div class="w-full max-w-6xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Course Details
        </h1>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-sm text-gray-500">ID</p>
                    <p class="font-medium text-gray-900">{{ $course->id }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Course Name</p>
                    <p class="font-medium text-gray-900">{{ $course->name }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-sm text-gray-500">Description</p>
                    <p class="text-gray-900">
                        {{ $course->description ?? 'No description provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Duration</p>
                    <p class="font-medium text-gray-900">{{ $course->duration }} weeks</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Fee</p>
                    <p class="font-medium text-gray-900">{{ $course->fee }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Status</p>
                    <p class="font-medium text-gray-900">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 mt-6 pt-4 border-t border-gray-200">
                <a
                    href="{{ route('courses.edit', $course) }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700"
                >
                    Edit Course
                </a>

                <a
                    href="{{ route('courses.index') }}"
                    class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300"
                >
                    Back to Courses
                </a>

            </div>
        </div>
    </div>
</x-layouts.app>