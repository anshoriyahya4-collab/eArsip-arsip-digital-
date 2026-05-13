<header class="bg-white border-b border-slate-200 sticky top-0 z-20 shadow-sm glass-panel">
    <div class="px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <button id="openSidebar" class="p-2 text-slate-600 rounded-lg lg:hidden hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors">
                <i data-lucide="menu" class="w-6 h-6"></i>
            </button>
            <div class="hidden sm:flex items-center gap-3">
                <img src="{{ asset('images/Logo-Komdigi.png') }}" alt="Logo Komdigi" class="h-8 w-auto object-contain">
                <h1 class="text-2xl font-bold text-slate-800 tracking-tight">@yield('header_title', 'Dashboard')</h1>
            </div>
        </div>

        <div class="flex items-center gap-4">
            
            <div class="hidden md:flex items-center gap-2 text-sm font-medium text-slate-500 bg-slate-100 px-3 py-1.5 rounded-full border border-slate-200">
                <i data-lucide="calendar" class="w-4 h-4 text-blue-600"></i>
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
            <!-- User Menu Dropdown placeholder -->
            <div class="relative group">
                <button class="flex items-center gap-2 p-1.5 rounded-full hover:bg-slate-100 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->username ?? 'Admin') }}&background=1e40af&color=fff&bold=true" alt="Avatar" class="w-8 h-8 rounded-full border border-slate-200 shadow-sm">
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500"></i>
                </button>
                
                <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-100 overflow-hidden transform scale-95 opacity-0 invisible group-hover:scale-100 group-hover:opacity-100 group-hover:visible transition-all duration-200 origin-top-right">
                    <div class="p-3 border-b border-slate-100 bg-slate-50">
                        <p class="text-sm font-medium text-slate-800">{{ auth()->user()->username ?? 'Admin' }}</p>
                        <p class="text-xs text-slate-500">Administrator</p>
                    </div>
                    <div class="p-1">
                        <a href="{{ route('password.change') }}" class="flex items-center gap-2 px-3 py-2 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700 rounded-lg transition-colors">
                            <i data-lucide="key" class="w-4 h-4"></i> Ubah Password
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 px-3 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 rounded-lg transition-colors text-left">
                                <i data-lucide="log-out" class="w-4 h-4"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

