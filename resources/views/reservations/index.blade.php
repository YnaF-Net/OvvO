<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-100 leading-tight">
                {{ __('Daftar Reservasi Kamar') }}
            </h2>
            <a href="{{ route('reservations.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg flex items-center gap-2">
                <i class="fa-solid fa-calendar-plus"></i>
                <span>Reservasi Baru</span>
            </a>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-6 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 p-4 rounded-xl flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-xl"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-400 text-sm font-semibold uppercase bg-slate-50/50 dark:bg-slate-900/50">
                        <th class="px-6 py-4">No. Booking</th>
                        <th class="px-6 py-4">Tamu</th>
                        <th class="px-6 py-4">Kamar & Tipe</th>
                        <th class="px-6 py-4">Check In - Check Out</th>
                        <th class="px-6 py-4">Total Malam</th>
                        <th class="px-6 py-4">Add-ons</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                    @forelse ($reservations as $reservation)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                            <td class="px-6 py-4 font-mono font-bold text-sm text-slate-800 dark:text-white">
                                {{ $reservation->booking_number }}
                            </td>
                            <td class="px-6 py-4 font-semibold">
                                {{ $reservation->guest->full_name }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-800 dark:text-white">Kamar {{ $reservation->room->room_number }}</span>
                                <span class="block text-xs text-indigo-600 dark:text-indigo-400">{{ $reservation->room->roomType->name }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium">
                                {{ $reservation->checkin_date->format('d M Y') }} - 
                                {{ $reservation->checkout_date->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-center font-mono">{{ $reservation->total_night }} Malam</td>
                            <td class="px-6 py-4 text-xs space-y-1">
                                @if($reservation->extra_bed_qty > 0)
                                    <span class="bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 border border-indigo-100 dark:border-indigo-900/50 px-2 py-0.5 rounded-full block text-center font-semibold">
                                        Extra Bed: {{ $reservation->extra_bed_qty }}
                                    </span>
                                @endif
                                @if($reservation->extra_breakfast_qty > 0)
                                    <span class="bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 border border-amber-100 dark:border-amber-900/50 px-2 py-0.5 rounded-full block text-center font-semibold">
                                        Extra Breakfast: {{ $reservation->extra_breakfast_qty }}
                                    </span>
                                @endif
                                @if($reservation->extra_bed_qty == 0 && $reservation->extra_breakfast_qty == 0)
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $badge = match($reservation->status) {
                                        'Reserved' => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/20 dark:text-blue-400 dark:border-blue-800',
                                        'CheckedIn', 'Occupied' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/20 dark:text-emerald-400 dark:border-emerald-800',
                                        'CheckedOut' => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-700',
                                        'InspectionPending' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/20 dark:text-amber-400 dark:border-amber-800',
                                        'InspectionApproved' => 'bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-950/20 dark:text-purple-400 dark:border-purple-800',
                                        default => 'bg-slate-50 text-slate-700 border-slate-200 dark:bg-slate-900 dark:text-slate-300',
                                    };
                                @endphp
                                <span class="border {{ $badge }} text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">
                                    {{ $reservation->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($reservation->status == 'Reserved')
                                    <a href="{{ route('reservations.checkin.form', $reservation->id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors inline-block">
                                        Check-In
                                    </a>
                                @elseif($reservation->status == 'CheckedIn')
                                    <form action="{{ route('reservations.request-inspection', $reservation->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors">
                                            Checkout
                                        </button>
                                    </form>
                                @elseif($reservation->status == 'InspectionPending')
                                    <span class="text-xs text-amber-500 font-semibold italic">Inspeksi HK</span>
                                @elseif($reservation->status == 'InspectionApproved')
                                    <form action="{{ route('reservations.checkout', $reservation->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors">
                                            Selesai Checkout
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400 italic">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-slate-400">
                                <i class="fa-solid fa-calendar-xmark text-4xl mb-3 block"></i>
                                Tidak ada data reservasi ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reservations->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $reservations->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
