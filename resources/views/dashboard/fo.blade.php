<!-- Front Office Dashboard Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-400">Check In Hari Ini</p>
                <h3 class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">{{ $checkInToday }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-900/50 flex items-center justify-center text-blue-600 dark:text-blue-400 font-bold">
                <i class="fa-solid fa-arrow-right-to-bracket text-xl"></i>
            </div>
        </div>
    </div>

    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-400">Check Out Hari Ini</p>
                <h3 class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">{{ $checkOutToday }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 dark:bg-rose-900/50 flex items-center justify-center text-rose-600 dark:text-rose-400 font-bold">
                <i class="fa-solid fa-arrow-right-from-bracket text-xl"></i>
            </div>
        </div>
    </div>

    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-400">Kamar Available</p>
                <h3 class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">{{ $availRoomsCount }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 dark:bg-emerald-900/50 flex items-center justify-center text-emerald-600 dark:text-emerald-400 font-bold">
                <i class="fa-solid fa-check-circle text-xl"></i>
            </div>
        </div>
    </div>

    <div class="glass-card rounded-2xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-400">Kamar Occupied</p>
                <h3 class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1">{{ $occupiedRoomsCount }}</h3>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 dark:bg-amber-900/50 flex items-center justify-center text-amber-600 dark:text-amber-400 font-bold">
                <i class="fa-solid fa-bed text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Front Office Quick Actions -->
<div class="glass-card rounded-2xl p-6 mt-6">
    <h3 class="font-bold text-lg text-slate-850 dark:text-white mb-4">Quick Actions</h3>
    <div class="flex flex-wrap gap-4">
        <a href="{{ route('reservations.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center gap-2 text-sm font-semibold">
            <i class="fa-solid fa-plus"></i> Reservasi Kamar Baru
        </a>
        <a href="{{ route('guests.create') }}" class="bg-slate-800 hover:bg-slate-700 text-white px-5 py-2.5 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center gap-2 text-sm font-semibold">
            <i class="fa-solid fa-user-plus"></i> Pendaftaran Tamu Baru
        </a>
        <a href="{{ route('fnb.order-form') }}" class="border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 px-5 py-2.5 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors flex items-center gap-2 text-sm font-semibold">
            <i class="fa-solid fa-utensils"></i> Order F&B
        </a>
        <a href="{{ route('laundry.request-form') }}" class="border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 px-5 py-2.5 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors flex items-center gap-2 text-sm font-semibold">
            <i class="fa-solid fa-shirt"></i> Order Laundry
        </a>
    </div>
</div>

<!-- Occupied Room Management list -->
<div class="glass-card rounded-2xl p-6 mt-6">
    <h3 class="font-bold text-lg text-slate-850 dark:text-white mb-4">Daftar Kamar Terisi (Occupied) & Checkout</h3>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-400 text-xs font-bold uppercase">
                    <th class="py-3 px-4">Kamar</th>
                    <th class="py-3 px-4">Tamu</th>
                    <th class="py-3 px-4">Tanggal Inap</th>
                    <th class="py-3 px-4">Status Reservasi</th>
                    <th class="py-3 px-4 text-right">Proses Checkout</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 dark:divide-slate-800 text-sm">
                @forelse($occupiedReservations as $res)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/10">
                        <td class="py-3 px-4 font-bold">Kamar {{ $res->room->room_number }}</td>
                        <td class="py-3 px-4 font-semibold">{{ $res->guest->full_name }}</td>
                        <td class="py-3 px-4 text-xs font-mono">{{ $res->checkin_date->format('d M Y') }} s/d {{ $res->checkout_date->format('d M Y') }}</td>
                        <td class="py-3 px-4">
                            @php
                                $badge = match($res->status) {
                                    'CheckedIn' => 'bg-emerald-50 text-emerald-700 border-emerald-250 dark:bg-emerald-950/20 dark:text-emerald-400',
                                    'InspectionPending' => 'bg-amber-50 text-amber-700 border-amber-250 dark:bg-amber-950/20 dark:text-amber-400',
                                    'InspectionApproved' => 'bg-purple-50 text-purple-700 border-purple-250 dark:bg-purple-950/20 dark:text-purple-400',
                                    default => 'bg-slate-100 text-slate-650',
                                };
                            @endphp
                            <span class="border {{ $badge }} text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">
                                {{ $res->status }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            @if($res->status == 'CheckedIn')
                                <form action="{{ route('reservations.request-inspection', $res->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold px-3 py-1.5 rounded-xl transition-colors">
                                        Minta Inspeksi HK
                                    </button>
                                </form>
                            @elseif($res->status == 'InspectionPending')
                                <button class="text-xs text-amber-500 font-bold italic" disabled>
                                    <i class="fa-solid fa-spinner fa-spin mr-1"></i> Menunggu Inspeksi HK
                                </button>
                            @elseif($res->status == 'InspectionApproved')
                                <form action="{{ route('reservations.checkout', $res->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5 rounded-xl transition-colors">
                                        Proses Checkout Selesai
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-slate-400 text-xs italic">
                            Tidak ada kamar yang terisi saat ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
