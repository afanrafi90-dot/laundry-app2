<nav x-data="{ open: false }" class="bg-white/95 backdrop-blur-md border-b border-slate-200 sticky top-0 z-40 transition-all">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-18 py-2">
            <div class="flex items-center gap-8">
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-500 flex items-center justify-center text-white shadow-md shadow-blue-500/20 group-hover:scale-105 transition-transform">
                        <i class="fa-solid fa-soap text-lg"></i>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-extrabold text-lg tracking-tight bg-gradient-to-r from-slate-900 to-slate-700 bg-clip-text text-transparent">
                            Laundry<span class="text-blue-600">App</span>
                        </span>
                        <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-widest -mt-1">
                            {{ Auth::user()->role === 'admin' ? 'Admin Portal' : 'Customer Service' }}
                        </span>
                    </div>
                </a>

                <!-- Navigation Links -->
                <div class="hidden sm:flex items-center space-x-1">
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                            class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                            <i class="fa-solid fa-chart-pie text-xs"></i>
                            Dashboard
                        </a>
                        <a href="{{ route('admin.laundries.index') }}"
                            class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2 {{ request()->routeIs('admin.laundries.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                            <i class="fa-solid fa-jug-detergent text-xs"></i>
                            Layanan
                        </a>
                        <a href="{{ route('admin.pelanggans.index') }}"
                            class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2 {{ request()->routeIs('admin.pelanggans.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                            <i class="fa-solid fa-users text-xs"></i>
                            Pelanggan
                        </a>
                        <a href="{{ route('admin.pesanans.index') }}"
                            class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2 {{ request()->routeIs('admin.pesanans.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                            <i class="fa-solid fa-receipt text-xs"></i>
                            Pesanan
                        </a>
                        <a href="{{ route('admin.laporan.index') }}"
                            class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2 {{ request()->routeIs('admin.laporan.*') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                            <i class="fa-solid fa-chart-line text-xs"></i>
                            Laporan
                        </a>
                    @else
                        <a href="{{ route('customer.dashboard') }}"
                            class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2 {{ request()->routeIs('customer.dashboard') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                            <i class="fa-solid fa-table-columns text-xs"></i>
                            Dashboard
                        </a>
                        <a href="{{ route('customer.order') }}"
                            class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2 {{ request()->routeIs('customer.order') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                            <i class="fa-solid fa-basket-shopping text-xs"></i>
                            Order Laundry
                        </a>
                        <a href="{{ route('customer.track') }}"
                            class="px-3.5 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-2 {{ request()->routeIs('customer.track') ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/70' }}">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                            Lacak Status
                        </a>
                    @endif
                </div>
            </div>

            <!-- Settings & Profile -->
            <div class="hidden sm:flex sm:items-center sm:gap-3">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ Auth::user()->role === 'admin' ? 'bg-purple-50 text-purple-700 border-purple-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ Auth::user()->role === 'admin' ? 'bg-purple-500' : 'bg-emerald-500' }}"></span>
                    {{ ucfirst(Auth::user()->role) }}
                </span>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3 py-2 border border-slate-200 text-sm font-semibold rounded-xl text-slate-700 bg-white hover:bg-slate-50 focus:outline-none transition shadow-sm">
                            <div class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs uppercase">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <span class="max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 border-b border-slate-100 text-xs text-slate-500">
                            Masuk sebagai <b>{{ Auth::user()->email }}</b>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2">
                            <i class="fa-regular fa-user text-xs"></i>
                            {{ __('Pengaturan Profil') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                                class="text-rose-600 hover:text-rose-700 flex items-center gap-2">
                                <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                                {{ __('Keluar / Logout') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger Button -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition">
                    <i class="fa-solid" :class="open ? 'fa-xmark text-lg' : 'fa-bars text-lg'"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Responsive Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-slate-100 bg-white px-4 pt-2 pb-4 space-y-1">
        @if(Auth::user()->role === 'admin')
            <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">Dashboard Admin</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.laundries.index')" :active="request()->routeIs('admin.laundries.*')">Layanan Laundry</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.pelanggans.index')" :active="request()->routeIs('admin.pelanggans.*')">Data Pelanggan</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.pesanans.index')" :active="request()->routeIs('admin.pesanans.*')">Data Pesanan</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.laporan.index')" :active="request()->routeIs('admin.laporan.*')">Laporan Keuangan</x-responsive-nav-link>
        @else
            <x-responsive-nav-link :href="route('customer.dashboard')" :active="request()->routeIs('customer.dashboard')">Dashboard Customer</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('customer.order')" :active="request()->routeIs('customer.order')">Order Laundry</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('customer.track')" :active="request()->routeIs('customer.track')">Lacak Status</x-responsive-nav-link>
        @endif

        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
            <div>
                <p class="font-bold text-sm text-slate-800">{{ Auth::user()->name }}</p>
                <p class="text-xs text-slate-500">{{ Auth::user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs font-bold text-rose-600 bg-rose-50 px-3 py-1.5 rounded-lg">Logout</button>
            </form>
        </div>
    </div>
</nav>
