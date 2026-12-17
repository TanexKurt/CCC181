<style>
    @keyframes spin-slow {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }
    @keyframes spin-reverse {
        from { transform: rotate(360deg); }
        to   { transform: rotate(0deg); }
    }
    @keyframes glow-pulse {
        0%, 100% { box-shadow: 0 0 18px 4px rgba(99,102,241,0.5), 0 0 40px 10px rgba(99,102,241,0.2); }
        50%       { box-shadow: 0 0 32px 8px rgba(139,92,246,0.75), 0 0 70px 20px rgba(139,92,246,0.35); }
    }
    @keyframes shimmer {
        0%   { background-position: -200% center; }
        100% { background-position:  200% center; }
    }
    @keyframes text-glow {
        0%, 100% { filter: drop-shadow(0 0 6px rgba(165,180,252,0.5)); }
        50%       { filter: drop-shadow(0 0 14px rgba(196,181,253,0.9)); }
    }

    .logo-ring-outer {
        position: absolute;
        inset: -12px;
        border-radius: 9999px;
        border: 1.5px dashed rgba(139,92,246,0.4);
        animation: spin-slow 10s linear infinite;
    }
    .logo-ring-inner {
        position: absolute;
        inset: -5px;
        border-radius: 9999px;
        border: 1.5px solid rgba(99,102,241,0.6);
        animation: spin-reverse 6s linear infinite;
    }
    .logo-circle {
        width: 110px;
        height: 110px;
        border-radius: 9999px;
        overflow: hidden;
        background: #0a0d1f;
        animation: glow-pulse 3s ease-in-out infinite;
    }
    .logo-circle img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        filter: brightness(1.15) contrast(1.1) saturate(1.2);
    }
    .brand-title {
        font-size: 1.1rem;
        letter-spacing: 0.55em;
        font-weight: 700;
        text-transform: uppercase;
        background: linear-gradient(90deg, #a5b4fc, #c4b5fd, #818cf8, #c4b5fd, #a5b4fc);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: shimmer 3s linear infinite, text-glow 3s ease-in-out infinite;
        user-select: none;
    }
    .brand-line {
        width: 6rem;
        height: 1px;
        background: linear-gradient(to right, transparent, rgba(139,92,246,0.8), transparent);
        margin-top: 0.5rem;
    }
</style>

<div class="min-h-screen flex flex-col justify-center items-center bg-[#070b19] px-6 py-12">
    <!-- Wolves Header Section -->
    <div class="flex flex-col items-center mb-8">

        <!-- Logo with spinning rings + glow -->
        <div style="position:relative; width:110px; height:110px; margin-bottom:1.5rem;">
            <div class="logo-ring-outer"></div>
            <div class="logo-ring-inner"></div>
            <div class="logo-circle">
                <img src="{{ asset('images/wolves-logo.png') }}" alt="Wolves Logo">
            </div>
        </div>

        <!-- Shimmering brand name -->
        <h1 class="brand-title">W O L V E S</h1>
        <div class="brand-line"></div>
    </div>

    <!-- Dark Guest Login Card -->
    <div class="w-full max-w-lg bg-[#0e1327]/60 border border-slate-800/40 backdrop-blur-md rounded-2xl p-10 shadow-2xl">
        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- Email Address Input -->
            <div>
                <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Email</label>
                <input id="email" class="block w-full rounded-lg bg-[#0a0e1c] border border-slate-800/60 py-3 px-4 text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 shadow-inner" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password Input -->
            <div>
                <label for="password" class="block text-sm font-medium text-slate-300 mb-2">Password</label>
                <input id="password" class="block w-full rounded-lg bg-[#0a0e1c] border border-slate-800/60 py-3 px-4 text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 shadow-inner" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded bg-[#0a0e1c] border-slate-800/80 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-0 w-4 h-4 cursor-pointer" name="remember">
                    <span class="ms-2 text-sm text-slate-400 select-none cursor-pointer">Remember me</span>
                </label>
            </div>

            <!-- Action Buttons Footer -->
            <div class="flex items-center justify-between pt-4">
                @if (Route::has('password.request'))
                    <a class="text-sm text-indigo-400 hover:text-indigo-300 underline focus:outline-none transition-colors" href="{{ route('password.request') }}">
                        Forgot your password?
                    </a>
                @endif

                <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm px-6 py-2.5 rounded-lg shadow-lg hover:shadow-indigo-500/20 active:scale-95 transition-all">
                    LOG IN
                </button>
            </div>
        </form>
    </div>
</div>
