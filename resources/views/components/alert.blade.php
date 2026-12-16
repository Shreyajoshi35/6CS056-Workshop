@if (session('success'))
    <div class="mb-4 p-4 rounded-md border border-green-300 bg-green-100 text-green-800" role="alert">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 p-4 rounded-md border border-red-300 bg-red-100 text-red-800" role="alert">
        <strong>Please fix the following errors:</strong>
        <ul class="mt-2 list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>
@endif