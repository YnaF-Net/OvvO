<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-100 leading-tight">
            {{ __('Daftar Riwayat Inspeksi Kamar') }}
        </h2>
    </x-slot>

    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-400 text-sm font-semibold uppercase bg-slate-50/50 dark:bg-slate-900/50">
                        <th class="px-6 py-4">Kamar</th>
                        <th class="px-6 py-4">Tamu</th>
                        <th class="px-6 py-4">Inspektor / HK</th>
                        <th class="px-6 py-4">Tanggal Inspeksi</th>
                        <th class="px-6 py-4">Kondisi Kamar</th>
                        <th class="px-6 py-4">Kerusakan & Barang Hilang</th>
                        <th class="px-6 py-4">Biaya Denda</th>
                        <th class="px-6 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                    @forelse ($inspections as $ins)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                            <td class="px-6 py-4 font-bold text-slate-800 dark:text-white">
                                Kamar {{ $ins->reservation->room->room_number }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $ins->reservation->guest->full_name }}
                            </td>
                            <td class="px-6 py-4 text-sm font-medium">
                                {{ $ins->inspector ? $ins->inspector->name : '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                {{ $ins->inspection_date ? $ins->inspection_date->format('d M Y H:i') : '-' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $ins->room_condition ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-xs space-y-1">
                                @if($ins->damages)
                                    <span class="text-rose-600 dark:text-rose-450 block font-semibold">Rusak: {{ $ins->damages }}</span>
                                @endif
                                @if($ins->missing_items)
                                    <span class="text-amber-600 dark:text-amber-450 block font-semibold">Hilang: {{ $ins->missing_items }}</span>
                                @endif
                                @if(!$ins->damages && !$ins->missing_items)
                                    <span class="text-slate-400">Tidak ada</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-mono font-bold text-slate-800 dark:text-slate-200">
                                Rp {{ number_format($ins->extra_charge, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $badge = $ins->status == 'Approved' 
                                        ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/20 dark:text-emerald-400 dark:border-emerald-800' 
                                        : 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/20 dark:text-rose-400 dark:border-rose-800';
                                @endphp
                                <span class="border {{ $badge }} text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider">
                                    {{ $ins->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-slate-400">
                                <i class="fa-solid fa-clipboard-list text-4xl mb-3 block"></i>
                                Belum ada riwayat inspeksi kamar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($inspections->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $inspections->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
