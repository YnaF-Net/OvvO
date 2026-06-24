<aside class="glass w-64 flex-shrink-0 z-20 border-r border-slate-200 dark:border-slate-800 hidden lg:block transition-all duration-300">
    <!-- Logo -->
    <div class="flex items-center justify-center h-20 border-b border-slate-200 dark:border-slate-800">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-xl shadow-lg">
                <i class="fa-solid fa-hotel"></i>
            </div>
            <span class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-400 dark:to-purple-400">hotel_OvvO</span>
        </div>
    </div>

    <!-- Navigation -->
    <div class="h-[calc(100vh-5rem)] overflow-y-auto py-4 px-3 space-y-1">
        <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Menus</p>
        
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200' }} transition-colors">
            <i class="fa-solid fa-border-all w-5"></i>
            <span>Dashboard</span>
        </a>

        @role('Administrator')
        <div class="pt-4">
            <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Master Data</p>
            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200 transition-colors">
                <i class="fa-solid fa-bed w-5"></i>
                <span>Tipe Kamar</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200 transition-colors">
                <i class="fa-solid fa-door-open w-5"></i>
                <span>Kamar</span>
            </a>
            <!-- And other admin links... -->
        </div>
        @endrole

        @role('Front Office|Administrator')
        <div class="pt-4">
            <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Front Office</p>
            <a href="{{ route('reservations.rooms') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('reservations.rooms') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200' }} transition-colors">
                <i class="fa-solid fa-bed w-5"></i>
                <span>Status & Kartu Kamar</span>
            </a>
            <a href="{{ route('reservations.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('reservations.index') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200' }} transition-colors">
                <i class="fa-solid fa-calendar-check w-5"></i>
                <span>Reservasi</span>
            </a>
            <a href="{{ route('guests.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('guests.index') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200' }} transition-colors">
                <i class="fa-solid fa-users w-5"></i>
                <span>Data Tamu</span>
            </a>
            <a href="{{ route('fnb.order-form') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('fnb.order-form') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200' }} transition-colors">
                <i class="fa-solid fa-utensils w-5"></i>
                <span>Pemesanan F&B</span>
            </a>
            <a href="{{ route('laundry.request-form') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('laundry.request-form') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200' }} transition-colors">
                <i class="fa-solid fa-shirt w-5"></i>
                <span>Pemesanan Laundry</span>
            </a>
        </div>
        @endrole

        @role('Housekeeping|Administrator')
        <div class="pt-4">
            <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Housekeeping</p>
            <a href="{{ route('housekeeping.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('housekeeping.dashboard') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200' }} transition-colors">
                <i class="fa-solid fa-broom w-5"></i>
                <span>HK Dashboard & Status</span>
            </a>
            <a href="{{ route('housekeeping.inspections') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('housekeeping.inspections') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200' }} transition-colors">
                <i class="fa-solid fa-magnifying-glass-chart w-5"></i>
                <span>Inspeksi Kamar</span>
            </a>
        </div>
        @endrole
        
        @role('FnB|Administrator')
        <div class="pt-4">
            <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Food & Beverage</p>
            <a href="{{ route('fnb.kitchen') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('fnb.kitchen') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200' }} transition-colors">
                <i class="fa-solid fa-kitchen-set w-5"></i>
                <span>Kitchen Dashboard</span>
            </a>
        </div>
        @endrole

        <div class="pt-4">
            <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Laporan</p>
            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('reports.index') ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 font-medium' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200' }} transition-colors">
                <i class="fa-solid fa-chart-line w-5"></i>
                <span>Laporan Operasional</span>
            </a>
        </div>
    </div>
</aside>
