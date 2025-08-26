<x-app-layout>
    <div class="w-full max-w-md bg-white shadow-md rounded-lg p-8">
        <h1 class="text-2xl font-bold text-gray-900 text-center">Sign in to your account</h1>
        <p class="text-gray-500 text-center mb-6">Welcome back! Please login.</p>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <input type="email" name="email" placeholder="Email"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    required autofocus>
                @error('email')
                    <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <input type="password" name="password" placeholder="Password"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    required>
                @error('password')
                    <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember me -->
            <div class="flex items-center justify-between">
                <label class="flex items-center text-sm text-gray-600">
                    <input type="checkbox" name="remember"
                        class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                    <span class="ml-2">Remember me</span>
                </label>
                <a href="#" class="text-sm text-indigo-600 hover:underline">
                    Forgot password?
                </a>
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit"
                    class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 transition">
                    Sign in
                </button>
            </div>
        </form>

        <!-- Create new account -->
        <p class="text-sm text-gray-600 text-center mt-4">
            New here?
            <a href="{{ route('register') }}" class="text-indigo-600 hover:underline">Create an account</a>
        </p>
    </div>
</x-app-layout>