<x-guest-layout>
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}"
                class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#d27a9d] focus:border-transparent outline-none transition"
                required autofocus>
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" name="password"
                class="w-full p-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-[#d27a9d] focus:border-transparent outline-none transition"
                required>
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center mb-6">
            <input type="checkbox" name="remember" id="remember"
                class="rounded border-gray-300 text-[#d27a9d] focus:ring-[#d27a9d]">
            <label for="remember" class="ml-2 text-sm text-gray-600">Remember me</label>
        </div>

        <button type="submit"
            class="w-full bg-[#7a4b5c] text-white py-3 rounded-xl font-semibold hover:bg-[#d27a9d] transition transform hover:scale-[1.02] active:scale-[0.98]">
            LOG IN
        </button>

        @if (Route::has('password.request'))
            <div class="text-center mt-4">
                <a href="{{ route('password.request') }}"
                    class="text-xs text-gray-500 hover:text-[#d27a9d] underline">Forgot password?</a>
            </div>
        @endif
    </form>
</x-guest-layout>
