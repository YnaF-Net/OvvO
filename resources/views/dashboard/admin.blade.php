<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
    <div class="glass-card rounded-2xl p-6 relative overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-indigo-500/10 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Reservasi</p>
                <h3 class="text-3xl font-bold text-slate-800 dark:text-white mt-1">{{ \App\Models\Reservation::count() }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-900/50 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                <i class="fa-solid fa-calendar-check text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-slate-400">Semua reservasi masuk</span>
        </div>
    </div>

    <!-- Card 2 -->
    <div class="glass-card rounded-2xl p-6 relative overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-purple-500/10 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Occupancy Rate</p>
                <h3 class="text-3xl font-bold text-slate-800 dark:text-white mt-1">{{ $occupancyRate }}%</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 dark:bg-purple-900/50 flex items-center justify-center text-purple-600 dark:text-purple-400">
                <i class="fa-solid fa-chart-pie text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-slate-400">Kamar terisi saat ini</span>
        </div>
    </div>

    <!-- Card 3 -->
    <div class="glass-card rounded-2xl p-6 relative overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-emerald-500/10 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Pendapatan Bulan Ini</p>
                <h3 class="text-xl font-bold text-slate-800 dark:text-white mt-1">Rp {{ number_format($monthRevenue ?? 0, 0, ',', '.') }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-900/50 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                <i class="fa-solid fa-wallet text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-slate-400">Transaksi lunas bulan ini</span>
        </div>
    </div>

    <!-- Card 4 -->
    <div class="glass-card rounded-2xl p-6 relative overflow-hidden group">
        <div class="absolute -right-6 -top-6 w-24 h-24 bg-amber-500/10 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500 dark:text-slate-400">Pending Tasks</p>
                <h3 class="text-3xl font-bold text-slate-800 dark:text-white mt-1">15</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-900/50 flex items-center justify-center text-amber-600 dark:text-amber-400">
                <i class="fa-solid fa-clock text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-slate-500">8 Checkout, 4 Laundry, 3 FnB</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
    <!-- Chart Section -->
    <div class="lg:col-span-2 glass-card rounded-2xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-lg text-slate-800 dark:text-white">Revenue Overview</h3>
            <select class="bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 p-2 text-slate-600 dark:text-slate-300">
                <option>This Week</option>
                <option>This Month</option>
                <option>This Year</option>
            </select>
        </div>
        <div class="h-72 w-full flex items-center justify-center bg-slate-50/50 dark:bg-slate-800/50 rounded-xl border border-dashed border-slate-200 dark:border-slate-700">
            <span class="text-slate-400">Chart will be rendered here</span>
        </div>
    </div>

    <!-- Recent Activity Section -->
    <div class="glass-card rounded-2xl p-6">
        <h3 class="font-bold text-lg text-slate-800 dark:text-white mb-4">Recent Activity</h3>
        <div class="space-y-4">
            <div class="flex gap-4">
                <div class="w-2 h-2 mt-2 rounded-full bg-indigo-500"></div>
                <div>
                    <p class="text-sm font-medium text-slate-800 dark:text-slate-200">New Reservation #HKJ-101</p>
                    <p class="text-xs text-slate-500">2 minutes ago by John Doe</p>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="w-2 h-2 mt-2 rounded-full bg-emerald-500"></div>
                <div>
                    <p class="text-sm font-medium text-slate-800 dark:text-slate-200">Check-In Room 204</p>
                    <p class="text-xs text-slate-500">15 minutes ago by FO Staff</p>
                </div>
            </div>
            <div class="flex gap-4">
                <div class="w-2 h-2 mt-2 rounded-full bg-amber-500"></div>
                <div>
                    <p class="text-sm font-medium text-slate-800 dark:text-slate-200">Room 305 needs cleaning</p>
                    <p class="text-xs text-slate-500">1 hour ago</p>
                </div>
            </div>
        </div>
    </div>
</div>
