<aside id="sidebar" class="flex flex-col w-64 h-screen px-4 py-8 overflow-y-auto bg-blue-800 border-r rtl:border-r-0 rtl:border-l text-white transition-transform duration-300 transform -translate-x-full lg:translate-x-0 fixed lg:relative z-40">
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <div class="p-1 bg-white rounded-lg backdrop-blur-sm">
                <img src="{{ asset('images/Logo-Komdigi.png') }}" alt="Logo Komdigi" class="h-8 w-auto object-contain">
            </div>
            <span class="text-xl font-bold text-white tracking-wide">e-Arsip <span class="text-blue-300">Aptika</span></span>
        </a>
        <button id="closeSidebar" class="lg:hidden text-white hover:text-blue-200">
            <i data-lucide="x" class="w-6 h-6"></i>
        </button>
    </div>

    <div class="flex flex-col justify-between flex-1 mt-6">
        <nav class="space-y-2">
            
            <p class="px-2 text-xs font-semibold tracking-wider text-blue-300 uppercase">Menu Utama</p>
            
            <a class="flex items-center px-4 py-3 mt-2 text-gray-100 transition-colors duration-200 transform rounded-xl hover:bg-blue-700 hover:text-white {{ request()->routeIs('dashboard') ? 'bg-blue-700 text-white shadow-inner' : '' }}" href="{{ route('dashboard') }}">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                <span class="mx-4 font-medium">Dashboard</span>
            </a>

            <a class="flex items-center px-4 py-3 mt-2 text-gray-100 transition-colors duration-200 transform rounded-xl hover:bg-blue-700 hover:text-white {{ request()->routeIs('surat.index', 'surat.create', 'surat.edit', 'surat.show') ? 'bg-blue-700 text-white shadow-inner' : '' }}" href="{{ route('surat.index') }}">
                <i data-lucide="folder-open" class="w-5 h-5"></i>
                <span class="mx-4 font-medium">Data Surat</span>
            </a>

            <hr class="my-4 border-blue-700">
            
            <p class="px-2 text-xs font-semibold tracking-wider text-blue-300 uppercase">Pengaturan</p>

            <a class="flex items-center px-4 py-3 mt-2 text-gray-100 transition-colors duration-200 transform rounded-xl hover:bg-blue-700 hover:text-white {{ request()->routeIs('password.change') ? 'bg-blue-700 text-white shadow-inner' : '' }}" href="{{ route('password.change') }}">
                <i data-lucide="lock" class="w-5 h-5"></i>
                <span class="mx-4 font-medium">Ubah Password</span>
            </a>
            
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="flex w-full items-center px-4 py-3 mt-2 text-red-200 transition-colors duration-200 transform rounded-xl hover:bg-red-500 hover:text-white">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <span class="mx-4 font-medium">Logout</span>
                </button>
            </form>
        </nav>

        <div class="mt-8">
            <div class="flex items-center gap-x-2">
                <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center border-2 border-blue-400">
                    <span class="font-bold text-sm">{{ strtoupper(substr(auth()->user()->username ?? 'A', 0, 1)) }}</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-sm font-semibold text-white">{{ auth()->user()->username ?? 'Admin' }}</span>
                    <span class="text-xs text-blue-300">Administrator</span>
                </div>
            </div>
        </div>
    </div>
</aside>

<!-- Mobile Overlay -->
<div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/50 z-30 hidden lg:hidden backdrop-blur-sm"></div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const closeBtn = document.getElementById('closeSidebar');
        const openBtn = document.getElementById('openSidebar'); // This will be in header

        if (openBtn) {
            openBtn.addEventListener('click', () => {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            });
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            });
        }

        if (overlay) {
            overlay.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            });
        }
    });
</script>
