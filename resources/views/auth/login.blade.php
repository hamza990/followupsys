<x-layouts.app>
    <section class="max-w-md mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-xl font-semibold mb-5">Sign in</h1>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="w-full rounded border-gray-300" />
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

            <label class="inline-flex items-center text-sm gap-2">
                <input type="checkbox" name="remember" value="1" class="rounded border-gray-300" />
                Remember me
            </label>

            <button type="submit" class="w-full rounded bg-gray-900 text-white px-4 py-2">Log in</button>
        </form>
    </section>
</x-layouts.app>
