<x-layouts.app>
    <section class="max-w-md mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-xl font-semibold mb-5">Create account</h1>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm mb-1">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus class="w-full rounded border-gray-300" />
                @error('name')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded border-gray-300" />
                @error('email')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm mb-1">Password</label>
                <input id="password" name="password" type="password" required class="w-full rounded border-gray-300" />
                @error('password')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm mb-1">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="w-full rounded border-gray-300" />
            </div>

            <button type="submit" class="w-full rounded bg-gray-900 text-white px-4 py-2">Register</button>
        </form>
    </section>
</x-layouts.app>
