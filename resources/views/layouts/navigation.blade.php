<nav class="bg-[#0f172a] border-b border-gray-800 relative z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <!-- Left Side: Logo + Nav Links -->
            <div class="flex items-center" style="gap: 1.5rem;">
                <!-- Wolf Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center" style="gap: 0.6rem; text-decoration:none;">
                    <img src="{{ asset('images/logo.png') }}" alt="Wolves Logo"
                         style="width:36px; height:36px; border-radius:9999px; border:1.5px solid rgba(99,102,241,0.7);
                                box-shadow: 0 0 10px rgba(99,102,241,0.5);
                                filter: brightness(1.8) sepia(1) saturate(8) hue-rotate(220deg);
                                object-fit:cover;">
                    <span style="color:#a5b4fc; font-weight:700; letter-spacing:0.18em; font-size:0.85rem;">WOLVES</span>
                </a>

                <!-- Separator -->
                <span style="width:1px; height:22px; background:rgba(255,255,255,0.1);"></span>

                <!-- Nav Links -->
                <a href="{{ route('dashboard') }}"
                   style="color:#67e8f9; font-weight:600; font-size:0.875rem; text-decoration:none; letter-spacing:0.05em;"
                   onmouseover="this.style.color='#a5b4fc'" onmouseout="this.style.color='#67e8f9'">
                    Dashboard
                </a>
                <a href="{{ route('product.index') }}"
                   style="color:#94a3b8; font-weight:500; font-size:0.875rem; text-decoration:none;"
                   onmouseover="this.style.color='#a5b4fc'" onmouseout="this.style.color='#94a3b8'">
                    Products
                </a>
            </div>

            <!-- Right Side: User Info + Actions -->
            <div class="flex items-center" style="gap: 1.25rem;">
                <span style="color:#cbd5e1; font-size:0.875rem; font-weight:500;">
                    {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit"
                            style="color:#f87171; font-size:0.875rem; font-weight:600; background:none; border:none; cursor:pointer; padding:0;"
                            onmouseover="this.style.color='#fca5a5'" onmouseout="this.style.color='#f87171'">
                        Log Out
                    </button>
                </form>
            </div>

        </div>
    </div>
</nav>
