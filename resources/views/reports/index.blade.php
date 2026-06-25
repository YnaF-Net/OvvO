<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-100 leading-tight">
                {{ __('Laporan Operasional & Keuangan') }}
            </h2>
            <button onclick="window.print()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center gap-2 text-sm font-semibold print:hidden">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Laporan</span>
            </button>
        </div>
    </x-slot>

    <!-- Date Range Filter Form -->
    <div class="glass-card rounded-2xl p-6 mb-6 print:hidden">
        <form action="{{ route('reports.index') }}" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
            <div class="flex-grow grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Tanggal Mulai</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Tanggal Selesai</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                </div>
            </div>
            <button type="submit" class="w-full md:w-auto bg-slate-800 hover:bg-slate-700 text-white font-bold px-6 py-2.5 rounded-xl transition-colors h-[42px] flex items-center justify-center gap-2">
                <i class="fa-solid fa-sync"></i>
                <span>Perbarui Data</span>
            </button>
        </form>
    </div>

    <!-- Summary Statistics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="glass-card rounded-2xl p-6 border border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-450 uppercase tracking-wider">Total Reservasi</p>
                <h3 class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">{{ $totalReservations }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-950 flex items-center justify-center text-blue-600 dark:text-blue-400">
                <i class="fa-solid fa-calendar-check text-xl"></i>
            </div>
        </div>

        <div class="glass-card rounded-2xl p-6 border border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-450 uppercase tracking-wider">Tingkat Hunian (Occupancy)</p>
                <h3 class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">{{ $occupancyRate }}%</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-950 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                <i class="fa-solid fa-bed text-xl"></i>
            </div>
        </div>

        <div class="glass-card rounded-2xl p-6 border border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-450 uppercase tracking-wider">Total Pendapatan Terbayar</p>
                <h3 class="text-2xl font-black text-indigo-600 dark:text-indigo-400 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-indigo-50 dark:bg-indigo-950 flex items-center justify-center text-indigo-600 dark:text-indigo-400">
                <i class="fa-solid fa-wallet text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Financial Revenue Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="glass-card rounded-2xl p-6 border border-slate-100 dark:border-slate-800">
            <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4">Rincian Sumber Pendapatan</h3>
            
            <div class="space-y-4 text-sm">
                <div class="flex justify-between items-center pb-2 border-b border-slate-100 dark:border-slate-850">
                    <span class="text-slate-650 dark:text-slate-400 font-medium">Sewa Kamar</span>
                    <strong class="font-mono text-slate-800 dark:text-white">Rp {{ number_format($roomRevenue, 0, ',', '.') }}</strong>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-slate-100 dark:border-slate-850">
                    <span class="text-slate-650 dark:text-slate-400 font-medium">Extra Bed (Add-on)</span>
                    <strong class="font-mono text-slate-800 dark:text-white">Rp {{ number_format($extraBedRevenue, 0, ',', '.') }}</strong>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-slate-100 dark:border-slate-850">
                    <span class="text-slate-650 dark:text-slate-400 font-medium">Extra Breakfast (Add-on)</span>
                    <strong class="font-mono text-slate-800 dark:text-white">Rp {{ number_format($extraBreakfastRevenue, 0, ',', '.') }}</strong>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-slate-100 dark:border-slate-850">
                    <span class="text-slate-650 dark:text-slate-400 font-medium">Food & Beverage (In-Room)</span>
                    <strong class="font-mono text-slate-800 dark:text-white">Rp {{ number_format($fnbRevenue, 0, ',', '.') }}</strong>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-slate-100 dark:border-slate-850">
                    <span class="text-slate-650 dark:text-slate-400 font-medium">Layanan Laundry</span>
                    <strong class="font-mono text-slate-800 dark:text-white">Rp {{ number_format($laundryRevenue, 0, ',', '.') }}</strong>
                </div>
                <div class="flex justify-between items-center pb-2 border-b border-slate-100 dark:border-slate-850">
                    <span class="text-slate-650 dark:text-slate-400 font-medium">Denda & Kerusakan Kamar</span>
                    <strong class="font-mono text-slate-800 dark:text-white">Rp {{ number_format($damageRevenue, 0, ',', '.') }}</strong>
                </div>
                <div class="flex justify-between items-center pt-2 text-base font-black text-slate-800 dark:text-white">
                    <span>Total Pendapatan</span>
                    <span class="font-mono text-indigo-600 dark:text-indigo-400">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Occupancy History calc or chart space -->
        <div class="glass-card rounded-2xl p-6 border border-slate-100 dark:border-slate-800 flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4">Tren Check-In Harian</h3>
                <div class="space-y-3 max-h-60 overflow-y-auto">
                    @forelse($occupancyHistory as $day)
                        <div class="flex justify-between text-sm">
                            <span class="font-medium">{{ Carbon::parse($day->checkin_date)->format('d M Y') }}</span>
                            <span class="bg-indigo-50 dark:bg-indigo-950/40 text-indigo-650 dark:text-indigo-400 font-semibold px-2 py-0.5 rounded">{{ $day->count }} Tamu Check-In</span>
                        </div>
                    @empty
                        <span class="text-slate-400 italic text-xs">Belum ada check-in tamu pada periode ini.</span>
                    @endforelse
                </div>
            </div>
            
            <div class="bg-slate-50 dark:bg-slate-900/50 p-4 rounded-xl text-xs text-slate-500 mt-4 leading-relaxed">
                <i class="fa-solid fa-circle-info mr-1"></i> Data di atas diambil dari semua transaksi lunas berstatus Paid dalam rentang tanggal filter yang ditentukan.
            </div>
        </div>
    </div>

    <!-- Kitchen F&B and Laundry Items charts/tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- F&B Top selling items -->
        <div class="glass-card rounded-2xl p-6 border border-slate-100 dark:border-slate-800">
            <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4">Menu Makanan & Minuman Terlaris</h3>
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="text-slate-400 border-b border-slate-100 dark:border-slate-850 pb-2">
                        <th class="pb-2">Nama Menu</th>
                        <th class="pb-2 text-center">Porsi Terjual</th>
                        <th class="pb-2 text-right">Total Penjualan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-850">
                    @forelse($topFood as $food)
                        <tr class="text-slate-700 dark:text-slate-300">
                            <td class="py-3 font-medium">{{ str_ireplace('ayla', 'OvvO', str_replace('F&B Order: ', '', $food->description)) }}</td>
                            <td class="py-3 text-center font-mono font-bold">{{ $food->total_qty }}</td>
                            <td class="py-3 text-right font-mono">Rp {{ number_format($food->total_sales, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-4 text-center text-slate-400 italic text-xs">Belum ada penjualan F&B.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Laundry Top Services -->
        <div class="glass-card rounded-2xl p-6 border border-slate-100 dark:border-slate-800">
            <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4">Layanan Laundry Terlaris</h3>
            <table class="w-full text-left text-sm border-collapse">
                <thead>
                    <tr class="text-slate-400 border-b border-slate-100 dark:border-slate-850 pb-2">
                        <th class="pb-2">Nama Layanan</th>
                        <th class="pb-2 text-center">Jumlah Cucian</th>
                        <th class="pb-2 text-right">Total Penjualan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-850">
                    @forelse($topLaundry as $lnd)
                        <tr class="text-slate-700 dark:text-slate-300">
                            <td class="py-3 font-medium">{{ preg_replace('/Laundry Service: (.*?) \(.*\)/', '$1', $lnd->description) }}</td>
                            <td class="py-3 text-center font-mono font-bold">{{ $lnd->total_qty }}</td>
                            <td class="py-3 text-right font-mono">Rp {{ number_format($lnd->total_sales, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-4 text-center text-slate-400 italic text-xs">Belum ada pemesanan laundry.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Print styling overrides -->
    <style>
        @media print {
            body {
                background-color: white !important;
                color: black !important;
                padding: 0 !important;
            }
            .print\:hidden, header, aside, nav, button {
                display: none !important;
            }
            .glass-card {
                border: none !important;
                background: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                max-width: 100% !important;
                margin-bottom: 20px !important;
            }
        }
    </style>
</x-app-layout>
