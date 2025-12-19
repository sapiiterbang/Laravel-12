<x-guest-layout>
    <div class="w-full">
        <!-- Mobile Logo (visible on small screens) -->
        <div class="lg:hidden flex flex-col items-center mb-8">
            <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 to-emerald-700 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/30 mb-4">
                <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
            </div>
            <h2 class="text-xl font-bold text-slate-800">GoatFarm</h2>
        </div>

        <!-- Header -->
        <div class="text-center lg:text-left mb-10">
            <h1 class="text-4xl lg:text-5xl font-extrabold text-slate-900 mb-3">
                Selamat Datang
            </h1>
            <p class="text-slate-500 text-base">
                Masuk ke GoatFarm Management System
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700 text-sm font-medium" :status="session('status')" />

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email Field -->
            <div>
                <input 
                    id="email" 
                    type="email" 
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    placeholder="Email"
                    required
                    autofocus
                    class="w-full px-5 py-4 bg-white border-2 border-slate-200 rounded-xl text-slate-700 placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-0 transition-colors duration-200 text-base @error('email') border-red-400 @enderror"
                />
                @error('email')
                    <p class="mt-2 text-sm text-red-500 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Password Field -->
            <div>
                <input 
                    id="password" 
                    type="password" 
                    name="password"
                    autocomplete="current-password"
                    placeholder="Password"
                    required
                    class="w-full px-5 py-4 bg-white border-2 border-slate-200 rounded-xl text-slate-700 placeholder-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-0 transition-colors duration-200 text-base @error('password') border-red-400 @enderror"
                />
                @error('password')
                    <p class="mt-2 text-sm text-red-500 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Forgot Password Link -->
            <div class="flex justify-end">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-emerald-600 hover:text-emerald-700 font-medium transition-colors">
                        Lupa password ?
                    </a>
                @endif
            </div>

            <!-- Remember Me & Divider -->
            <div class="flex items-center gap-4 py-2">
                <label class="flex items-center cursor-pointer group">
                    <input 
                        type="checkbox" 
                        name="remember"
                        class="w-4 h-4 text-emerald-600 bg-white border-2 border-slate-300 rounded focus:ring-emerald-500 focus:ring-2 transition-colors cursor-pointer"
                    />
                    <span class="ml-2 text-sm text-slate-600 group-hover:text-slate-800 transition-colors">
                        Ingat saya
                    </span>
                </label>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit"
                class="w-full py-4 px-6 bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-500 hover:to-emerald-400 text-white font-semibold rounded-full shadow-lg shadow-emerald-500/30 hover:shadow-xl hover:shadow-emerald-500/40 focus:outline-none focus:ring-4 focus:ring-emerald-500/30 transition-all duration-300 transform hover:-translate-y-0.5 text-base"
            >
                Login
            </button>
        </form>

        <!-- Footer -->
        <div class="mt-10 text-center">
            <p class="text-sm text-slate-400">
                Hanya untuk Admin & Kasir yang terdaftar
            </p>
        </div>

        <!-- Copyright -->
        <p class="text-center text-xs text-slate-400 mt-8">
            &copy; {{ date('Y') }} GoatFarm Management System
        </p>
    </div>
</x-guest-layout>
