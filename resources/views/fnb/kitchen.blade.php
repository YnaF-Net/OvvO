<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-100 leading-tight">
            {{ __('Dapur & Kitchen - Food & Beverage') }}
        </h2>
    </x-slot>

    @if (session('success'))
        <div class="mb-6 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 p-4 rounded-xl flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-xl"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Active kitchen orders -->
        <div class="lg:col-span-2 space-y-6">
            <div class="glass-card rounded-2xl p-6">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-fire-burner text-indigo-650"></i>
                    <span>Antrean Pesanan Aktif</span>
                </h3>

                <div class="space-y-6">
                    @forelse($orders as $order)
                        <div class="border border-slate-100 dark:border-slate-800 rounded-2xl p-6 hover:shadow-md transition-all">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <span class="text-xs text-slate-400 block">Nomor Kamar</span>
                                    <strong class="text-xl text-slate-800 dark:text-white">Kamar {{ $order->reservation->room->room_number }}</strong>
                                    <span class="block text-xs text-slate-400 mt-1">Tamu: {{ $order->reservation->guest->full_name }}</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs text-slate-400 block">Jam Pesanan</span>
                                    <span class="font-mono text-sm font-semibold">{{ $order->order_date->format('H:i') }}</span>
                                    
                                    @php
                                        $badge = match($order->status) {
                                            'Pending' => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/20 dark:text-rose-400 dark:border-rose-800',
                                            'Preparing' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/20 dark:text-amber-400 dark:border-amber-800',
                                            'Delivered' => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/20 dark:text-blue-400 dark:border-blue-800',
                                            default => 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400',
                                        };
                                    @endphp
                                    <span class="border {{ $badge }} text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider block mt-2">
                                        {{ $order->status }}
                                    </span>
                                </div>
                            </div>

                            <!-- Order Items -->
                            <div class="border-t border-b border-slate-50 dark:border-slate-800/50 py-4 mb-4">
                                <ul class="space-y-2">
                                    @foreach($order->items as $item)
                                        <li class="flex justify-between text-sm">
                                            <span class="text-slate-700 dark:text-slate-300 font-medium">{{ str_ireplace('ayla', 'OvvO', $item->menu->menu_name) }}</span>
                                            <strong class="font-mono text-indigo-600 dark:text-indigo-400">x{{ $item->qty }}</strong>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <!-- Actions -->
                            <div class="flex justify-between items-center gap-4">
                                <!-- View invoice link -->
                                @if($order->invoice)
                                    <a href="{{ route('invoices.show', $order->invoice->id) }}" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline flex items-center gap-1">
                                        <i class="fa-solid fa-receipt"></i>
                                        <span>Invoice terpisah: {{ $order->invoice->invoice_number }}</span>
                                    </a>
                                @endif

                                <form action="{{ route('fnb.update-status', $order->id) }}" method="POST" class="flex gap-2">
                                    @csrf
                                    @if($order->status == 'Pending')
                                        <button type="submit" name="status" value="Preparing" class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-colors">
                                            Mulai Siapkan (Prepare)
                                        </button>
                                    @elseif($order->status == 'Preparing')
                                        <button type="submit" name="status" value="Delivered" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-colors">
                                            Antar ke Kamar (Deliver)
                                        </button>
                                    @elseif($order->status == 'Delivered')
                                        <button type="submit" name="status" value="Completed" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-colors">
                                            Selesaikan (Complete)
                                        </button>
                                    @endif
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 text-slate-400">
                            <i class="fa-solid fa-circle-check text-5xl mb-3 block text-emerald-500"></i>
                            Semua pesanan telah diselesaikan. Dapur bersih!
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Order History -->
        <div class="lg:col-span-1 space-y-6">
            <div class="glass-card rounded-2xl p-6">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Riwayat Dapur Selesai</h3>
                <div class="space-y-4">
                    @forelse($history as $hist)
                        <div class="border-b border-slate-50 dark:border-slate-800 pb-3 last:border-0 last:pb-0">
                            <div class="flex justify-between items-start">
                                <div>
                                    <strong class="text-sm text-slate-800 dark:text-white block">Kamar {{ $hist->reservation->room->room_number }}</strong>
                                    <span class="text-xs text-slate-400">{{ $hist->reservation->guest->full_name }}</span>
                                </div>
                                <span class="text-[10px] bg-slate-100 dark:bg-slate-800 text-slate-500 px-2 py-0.5 rounded font-mono">{{ $hist->order_date->format('d M') }}</span>
                            </div>
                            <div class="text-xs text-slate-500 mt-2">
                                @foreach($hist->items as $item)
                                    <span>{{ str_ireplace('ayla', 'OvvO', $item->menu->menu_name) }} (x{{ $item->qty }}), </span>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <span class="text-slate-400 text-xs italic block">Belum ada riwayat penyelesaian hari ini.</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
