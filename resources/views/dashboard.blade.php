<x-app-layout>
    <div style="max-width:1100px; margin:0 auto; padding:2.5rem 1.5rem;">

        <!-- Page Title -->
        <div style="margin-bottom:2rem;">
            <h1 style="color:#e2e8f0; font-size:1.6rem; font-weight:700; margin:0 0 0.3rem 0;">Dashboard</h1>
            <p style="color:#475569; font-size:0.875rem; margin:0;">Welcome back, <span style="color:#a5b4fc; font-weight:600;">{{ Auth::user()->name }}</span></p>
        </div>

        <!-- Stats Row -->
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px,1fr)); gap:1rem; margin-bottom:2.5rem;">
            <div style="background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.07); border-radius:0.875rem; padding:1.25rem;">
                <p style="color:#64748b; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.08em; margin:0 0 0.5rem 0;">Role</p>
                <p style="color:#a5b4fc; font-size:1.25rem; font-weight:700; margin:0;">{{ ucfirst(Auth::user()->role) }}</p>
            </div>
            <div style="background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.07); border-radius:0.875rem; padding:1.25rem;">
                <p style="color:#64748b; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.08em; margin:0 0 0.5rem 0;">Status</p>
                <p style="color:#86efac; font-size:1.25rem; font-weight:700; margin:0;">Active</p>
            </div>
            <div style="background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.07); border-radius:0.875rem; padding:1.25rem;">
                <p style="color:#64748b; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.08em; margin:0 0 0.5rem 0;">Access</p>
                <p style="color:#7dd3fc; font-size:1.25rem; font-weight:700; margin:0;">{{ Auth::user()->role === 'admin' ? 'Full' : 'View Only' }}</p>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div style="display:grid; grid-template-columns:1fr 320px; gap:1.5rem; align-items:start;">

            <!-- Left: Activity / Welcome Panel -->
            <div style="background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.07); border-radius:1rem; padding:2rem;">
                <h3 style="color:#e2e8f0; font-size:1rem; font-weight:600; margin:0 0 1rem 0;">📋 Overview</h3>
                <p style="color:#64748b; font-size:0.875rem; line-height:1.7; margin:0 0 1.25rem 0;">
                    You are currently logged in to the <span style="color:#a5b4fc; font-weight:600;">Wolves Inventory System</span>.
                    Use the navigation above to manage products.
                </p>

                @if(Auth::user()->role === 'admin')
                <div style="background:rgba(99,102,241,0.08); border:1px solid rgba(99,102,241,0.2); border-radius:0.75rem; padding:1rem;">
                    <p style="color:#a5b4fc; font-size:0.8rem; font-weight:600; margin:0 0 0.3rem 0;">🛡️ Admin Access</p>
                    <p style="color:#64748b; font-size:0.8rem; margin:0;">You can create, edit, and delete products.</p>
                </div>
                @else
                <div style="background:rgba(14,165,233,0.07); border:1px solid rgba(14,165,233,0.2); border-radius:0.75rem; padding:1rem;">
                    <p style="color:#7dd3fc; font-size:0.8rem; font-weight:600; margin:0 0 0.3rem 0;">👁️ User Access</p>
                    <p style="color:#64748b; font-size:0.8rem; margin:0;">You can browse and view product listings.</p>
                </div>
                @endif
            </div>

            <!-- Right: My Profile Card -->
            <div style="background:rgba(255,255,255,0.03); border:1px solid rgba(255,255,255,0.07); border-radius:1rem; padding:1.75rem;">
                <h3 style="color:#e2e8f0; font-size:1rem; font-weight:600; margin:0 0 1.25rem 0;">👤 My Profile</h3>

                <!-- Avatar -->
                <div style="display:flex; align-items:center; gap:0.875rem; margin-bottom:1.5rem;">
                    <div style="width:48px; height:48px; border-radius:9999px; background:linear-gradient(135deg,#6366f1,#8b5cf6);
                                display:flex; align-items:center; justify-content:center;
                                color:#fff; font-size:1.2rem; font-weight:700; flex-shrink:0;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <p style="color:#e2e8f0; font-weight:600; font-size:0.9rem; margin:0 0 0.2rem 0;">{{ Auth::user()->name }}</p>
                        <p style="color:#64748b; font-size:0.75rem; margin:0;">{{ Auth::user()->email }}</p>
                    </div>
                </div>

                <!-- Info rows -->
                <div style="display:flex; flex-direction:column; gap:0.75rem; margin-bottom:1.5rem;">
                    <div style="display:flex; justify-content:space-between; align-items:center; padding-bottom:0.75rem; border-bottom:1px solid rgba(255,255,255,0.05);">
                        <span style="color:#64748b; font-size:0.8rem;">Role</span>
                        <span style="color:#a5b4fc; font-size:0.8rem; font-weight:600; background:rgba(99,102,241,0.15); padding:0.15rem 0.6rem; border-radius:9999px;">
                            {{ ucfirst(Auth::user()->role) }}
                        </span>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="color:#64748b; font-size:0.8rem;">Account</span>
                        <span style="color:#86efac; font-size:0.8rem; font-weight:600;">● Active</span>
                    </div>
                </div>

                <!-- Edit Profile Button -->
                <a href="{{ route('profile.edit') }}"
                   style="display:block; text-align:center; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1);
                          color:#cbd5e1; font-size:0.8rem; font-weight:600; padding:0.6rem; border-radius:0.6rem; text-decoration:none;"
                   onmouseover="this.style.background='rgba(255,255,255,0.1)'" onmouseout="this.style.background='rgba(255,255,255,0.05)'">
                    Edit Profile
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
