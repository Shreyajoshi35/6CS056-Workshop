<x-layouts.app title="Register">

    <div class="w-full max-w-md mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">
            Register
        </h1>
        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <x-form-input
                name="name"
                label="Name"
                type="text"
                required
            />

            <x-form-input
                name="email"
                label="Email"
                type="email"
                required
            />

            <x-form-input
                name="password"
                label="Password"
                type="password"
                required
            />

            <x-form-input
                name="password_confirmation"
                label="Confirm Password"
                type="password"
                required
            />

            <button type="submit"class="bg-blue-600 text-white px-4 py-2.5 rounded-md hover:bg-blue-700 transition cursor-pointer">
                Register
            </button>
        </form>
    </div>
</x-layouts.app>