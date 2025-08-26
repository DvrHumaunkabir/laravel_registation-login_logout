<x-app-layout>
    <div class="w-full max-w-md bg-white shadow-md rounded-lg p-8">
        <h1 class="text-2xl font-bold text-gray-900 text-center">Create your account</h1>
        <p class="text-gray-500 text-center mb-6">It's quick and easy.</p>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            <!-- Name -->
             @csrf
       <!-- Name -->
<input type="text" name="name" placeholder="Name"
    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
  @error('name')
  <div class="text-red-500 mt-2 text-sm">{{ $message }}</div>
  @enderror
<!-- Email -->
<input type="email" name="email" placeholder="Email"
    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">

<!-- Password -->
<input type="password" name="password" placeholder="Password"
    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">

<!-- Confirm Password -->
<input type="password" name="password_confirmation" placeholder="Confirm Password"
    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">

            <!-- Submit Button -->
            <div>
                <button type="submit"
                    class="w-full bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 transition">
                    Create account
                </button>
            </div>
        </form>

        <p class="text-sm text-gray-600 text-center mt-4">
            Already have an account?
            <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Sign in</a>
        </p>
    </div>
</x-app-layout>