s@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp

<x-form-input
    name="name"
    label="Course Name"
    :value="old('name', $course->name)"
/>

<x-form-textarea
    name="description"
    label="Description"
    :value="old('description', $course->description)"
/>

<x-form-input
    name="duration"
    label="Duration (weeks)"
    type="number"
    :value="old('duration', $course->duration)"
/>

<x-form-input
    name="fee"
    label="Course Fee"
    type="number"
    :value="old('fee', $course->fee)"
/>

<div class="w-full">

    <label for="is_active" class="block text-sm font-medium text-gray-700 mb-2">
        Status
    </label>

    <select
        name="is_active"
        id="is_active"
        required
        class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
    >
        <option value="1" @selected(old('is_active', $course->is_active) == 1)>
            Active
        </option>

        <option value="0" @selected(old('is_active', $course->is_active) == 0)>
            Inactive
        </option>
    </select>

    @error('is_active')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror

</div>