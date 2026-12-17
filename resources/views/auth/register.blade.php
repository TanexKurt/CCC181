<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wolves - Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes spin-cw  { from { transform: rotate(0deg); }   to { transform: rotate(360deg); } }
        @keyframes spin-ccw { from { transform: rotate(360deg); } to { transform: rotate(0deg); } }
        @keyframes glow-breathe {
            0%,100% { box-shadow: 0 0 18px 4px rgba(99,102,241,0.55), 0 0 45px 12px rgba(99,102,241,0.2); }
            50%      { box-shadow: 0 0 35px 9px rgba(139,92,246,0.8), 0 0 80px 22px rgba(139,92,246,0.35); }
        }
        @keyframes shimmer-text {
            0%   { background-position: -200% center; }
            100% { background-position:  200% center; }
        }
        @keyframes text-flicker {
            0%,100% { filter: drop-shadow(0 0 5px rgba(165,180,252,0.5)); }
            50%      { filter: drop-shadow(0 0 16px rgba(196,181,253,1)); }
        }

        .logo-wrap       { position:relative; width:110px; height:110px; margin-bottom:1.4rem; }
        .ring-outer      { position:absolute; inset:-13px; border-radius:9999px; border:1.5px dashed rgba(139,92,246,0.45); animation:spin-cw 10s linear infinite; }
        .ring-inner      { position:absolute; inset:-5px;  border-radius:9999px; border:1.5px solid rgba(99,102,241,0.65); animation:spin-ccw 6s linear infinite; }
        .logo-circle     { width:110px; height:110px; border-radius:9999px; overflow:hidden; background:#0a0d1f; animation:glow-breathe 3s ease-in-out infinite; }
        .logo-circle img { width:100%; height:100%; object-fit:cover; display:block; filter: brightness(1.8) sepia(1) saturate(8) hue-rotate(220deg); }

        .brand-name {
            display: block;
            width: 100%;
            font-size:0.95rem;
            letter-spacing:0.45em;
            padding-left:0.45em;
            font-weight:700;
            text-transform:uppercase;
            text-align:center;
            background: linear-gradient(90deg,#a5b4fc,#c4b5fd,#818cf8,#c4b5fd,#a5b4fc);
            background-size:200% auto;
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            background-clip:text;
            animation: shimmer-text 3s linear infinite, text-flicker 3s ease-in-out infinite;
            user-select:none;
        }
        .brand-line {
            width:5rem; height:1px;
            background:linear-gradient(to right, transparent, rgba(139,92,246,0.85), transparent);
            margin-top:0.5rem;
        }
    </style>
</head>
<body class="bg-[#070b19] antialiased" style="margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center;">
    <div style="width:100%; max-width:32rem; padding:1.5rem; display:flex; flex-direction:column; align-items:center;">

        <!-- Wolves Header -->
        <div class="flex flex-col items-center mb-8">
            <div class="logo-wrap">
                <div class="ring-outer"></div>
                <div class="ring-inner"></div>
                <div class="logo-circle">
                    <img src="{{ asset('images/logo.png') }}" alt="Wolves Logo">
                </div>
            </div>
            <h1 class="brand-name">W O L V E S</h1>
            <div class="brand-line"></div>
        </div>

        <!-- Register Card -->
        <div style="width:100%;" class="bg-[#0e1327]/60 border border-slate-800/40 backdrop-blur-md rounded-2xl p-10 shadow-2xl">
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-300 mb-2">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                        class="block w-full rounded-lg bg-[#0a0e1c] border border-slate-800/60 py-3 px-4 text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 shadow-inner transition-colors">
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400 text-sm" />
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                        class="block w-full rounded-lg bg-[#0a0e1c] border border-slate-800/60 py-3 px-4 text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 shadow-inner transition-colors">
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400 text-sm" />
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-300 mb-2">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                        class="block w-full rounded-lg bg-[#0a0e1c] border border-slate-800/60 py-3 px-4 text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 shadow-inner transition-colors">
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400 text-sm" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-300 mb-2">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        class="block w-full rounded-lg bg-[#0a0e1c] border border-slate-800/60 py-3 px-4 text-slate-100 placeholder-slate-600 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 shadow-inner transition-colors">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400 text-sm" />
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between pt-2">
                    <a href="{{ route('login') }}" class="text-sm text-indigo-400 hover:text-indigo-300 underline transition-colors">
                        Already registered?
                    </a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm px-6 py-2.5 rounded-lg shadow-lg active:scale-95 transition-all">
                        REGISTER
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
