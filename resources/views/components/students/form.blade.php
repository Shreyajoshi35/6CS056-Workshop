
@php
    $student = $student ?? new \App\Models\Student();
@endphp

<x-form-input
    name="name"
    label="Student Name"
    :value="old('name', $student->name)"
/>

<x-form-input
    name="email"
    label="Email"
    type="email"
    :value="old('email', $student->email)"
/>

<x-form-input
    name="phone"
    label="Phone"
    :value="old('phone', $student->phone)"
/>

<x-form-textarea
    name="address"
    label="Address"
    :value="old('address', $student->address)"
/>

<x-form-input
    name="date_of_birth"
    label="Date of Birth"
    type="date"
    :value="old('date_of_birth', $student->date_of_birth)"
/>
