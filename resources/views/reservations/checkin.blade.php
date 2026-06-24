<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-100 leading-tight">
            {{ __('Proses Check-In Reservasi') }}
        </h2>
    </x-slot>

    @if ($errors->any())
        <div class="mb-6 bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-300 p-4 rounded-xl">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 max-w-6xl mx-auto">
        <!-- Guest & Room details -->
        <div class="lg:col-span-1 space-y-6">
            <div class="glass-card rounded-2xl p-6 border border-slate-100 dark:border-slate-850">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Detail Reservasi</h3>
                <div class="space-y-4 text-slate-800 dark:text-slate-200">
                    <div>
                        <span class="text-xs text-slate-400 dark:text-slate-500 uppercase block">No. Booking</span>
                        <strong class="font-mono text-indigo-600 dark:text-indigo-400">{{ $reservation->booking_number }}</strong>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 dark:text-slate-500 uppercase block">Tamu</span>
                        <strong class="text-lg">{{ $reservation->guest->full_name }}</strong>
                        <span class="block text-sm text-slate-500">{{ $reservation->guest->phone }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 dark:text-slate-500 uppercase block">Kamar</span>
                        <strong>Kamar {{ $reservation->room->room_number }} (Floor {{ $reservation->room->floor }})</strong>
                        <span class="block text-sm text-slate-500">{{ $reservation->room->roomType->name }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 dark:text-slate-500 uppercase block">Durasi Menginap</span>
                        <strong>{{ $reservation->checkin_date->format('d M Y') }} s/d {{ $reservation->checkout_date->format('d M Y') }}</strong>
                        <span class="block text-sm text-slate-500">({{ $reservation->total_night }} Malam)</span>
                    </div>
                </div>
            </div>

            <div class="glass-card rounded-2xl p-6 border border-slate-100 dark:border-slate-850">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Layanan Tambahan (Add-ons)</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-600 dark:text-slate-400">Extra Bed</span>
                        <span class="font-bold bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 px-3 py-1 rounded-full text-xs">
                            {{ $reservation->extra_bed_qty }} Unit
                        </span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-slate-600 dark:text-slate-400">Extra Breakfast</span>
                        <span class="font-bold bg-amber-50 dark:bg-amber-950 text-amber-600 dark:text-amber-400 px-3 py-1 rounded-full text-xs">
                            {{ $reservation->extra_breakfast_qty }} Pax
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Checkin details form -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Price Summary Box -->
            <div class="glass-card rounded-2xl p-6 border border-slate-100 dark:border-slate-850">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Rincian Pembayaran Kamar</h3>
                
                @php
                    $roomPrice = $reservation->room->roomType->base_price;
                    $roomCost = $roomPrice * $reservation->total_night;
                    $extraBedCost = $reservation->extra_bed_qty * $reservation->total_night * 150000;
                    $extraBreakfastCost = $reservation->extra_breakfast_qty * $reservation->total_night * 50000;
                    $subtotal = $roomCost + $extraBedCost + $extraBreakfastCost;
                    $tax = $subtotal * 0.10;
                    $grandTotal = $subtotal + $tax;
                @endphp

                <div class="space-y-3 text-sm text-slate-600 dark:text-slate-400">
                    <div class="flex justify-between">
                        <span>Biaya Sewa Kamar ({{ $reservation->total_night }} Malam x Rp {{ number_format($roomPrice, 0, ',', '.') }})</span>
                        <span class="font-mono text-slate-800 dark:text-slate-200">Rp {{ number_format($roomCost, 0, ',', '.') }}</span>
                    </div>
                    
                    @if($reservation->extra_bed_qty > 0)
                        <div class="flex justify-between">
                            <span>Biaya Extra Bed ({{ $reservation->extra_bed_qty }} Unit x {{ $reservation->total_night }} Malam)</span>
                            <span class="font-mono text-slate-800 dark:text-slate-200">Rp {{ number_format($extraBedCost, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    @if($reservation->extra_breakfast_qty > 0)
                        <div class="flex justify-between">
                            <span>Biaya Extra Breakfast ({{ $reservation->extra_breakfast_qty }} Pax x {{ $reservation->total_night }} Malam)</span>
                            <span class="font-mono text-slate-800 dark:text-slate-200">Rp {{ number_format($extraBreakfastCost, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="border-t border-slate-100 dark:border-slate-800 my-2 pt-2 flex justify-between">
                        <span>Subtotal</span>
                        <span class="font-mono text-slate-800 dark:text-slate-200">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span>Pajak (10%)</span>
                        <span class="font-mono text-slate-800 dark:text-slate-200">Rp {{ number_format($tax, 0, ',', '.') }}</span>
                    </div>

                    <div class="border-t border-slate-200 dark:border-slate-700 my-2 pt-3 flex justify-between text-base font-bold text-slate-800 dark:text-white">
                        <span>Total Tagihan Kamar (Lunas Saat Check-in)</span>
                        <span class="font-mono text-indigo-600 dark:text-indigo-400">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Form Details -->
            <div class="glass-card rounded-2xl p-8">
                <form action="{{ route('reservations.checkin', $reservation->id) }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4 border-b border-slate-100 dark:border-slate-800 pb-2">Metode Pembayaran Kamar</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <label class="border border-slate-200 dark:border-slate-700 rounded-xl p-4 flex flex-col items-center justify-center cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                                <input type="radio" name="payment_method" value="Cash" required checked class="mb-2 text-indigo-600 focus:ring-indigo-500">
                                <i class="fa-solid fa-money-bill-wave text-xl text-slate-500 dark:text-slate-400 mb-1"></i>
                                <span class="text-xs font-semibold">CASH</span>
                            </label>
                            
                            <label class="border border-slate-200 dark:border-slate-700 rounded-xl p-4 flex flex-col items-center justify-center cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                                <input type="radio" name="payment_method" value="Transfer Bank" class="mb-2 text-indigo-600 focus:ring-indigo-500">
                                <i class="fa-solid fa-building-columns text-xl text-slate-500 dark:text-slate-400 mb-1"></i>
                                <span class="text-xs font-semibold">TRANSFER</span>
                            </label>

                            <label class="border border-slate-200 dark:border-slate-700 rounded-xl p-4 flex flex-col items-center justify-center cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                                <input type="radio" name="payment_method" value="QRIS" class="mb-2 text-indigo-600 focus:ring-indigo-500">
                                <i class="fa-solid fa-qrcode text-xl text-slate-500 dark:text-slate-400 mb-1"></i>
                                <span class="text-xs font-semibold">QRIS</span>
                            </label>

                            <label class="border border-slate-200 dark:border-slate-700 rounded-xl p-4 flex flex-col items-center justify-center cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                                <input type="radio" name="payment_method" value="Credit Card" class="mb-2 text-indigo-600 focus:ring-indigo-500">
                                <i class="fa-solid fa-credit-card text-xl text-slate-500 dark:text-slate-400 mb-1"></i>
                                <span class="text-xs font-semibold">CARD</span>
                            </label>
                        </div>
                    </div>

                    <div x-data="{ depositType: 'none' }">
                        <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4 border-b border-slate-100 dark:border-slate-800 pb-2">Jaminan Deposit Check-In</h3>
                        
                        <div class="grid grid-cols-3 gap-4 mb-6">
                            <label class="border border-slate-200 dark:border-slate-700 rounded-xl p-3 flex items-center justify-center cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                                <input type="radio" name="deposit_type" value="none" x-model="depositType" class="mr-2 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-xs font-semibold">Tanpa Jaminan</span>
                            </label>
                            
                            <label class="border border-slate-200 dark:border-slate-700 rounded-xl p-3 flex items-center justify-center cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                                <input type="radio" name="deposit_type" value="identity_card" x-model="depositType" class="mr-2 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-xs font-semibold">Tahan Kartu Identitas</span>
                            </label>

                            <label class="border border-slate-200 dark:border-slate-700 rounded-xl p-3 flex items-center justify-center cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                                <input type="radio" name="deposit_type" value="money" x-model="depositType" class="mr-2 text-indigo-600 focus:ring-indigo-500">
                                <span class="text-xs font-semibold">Deposito Uang</span>
                            </label>
                        </div>

                        <!-- ID Card Hold inputs -->
                        <div x-show="depositType == 'identity_card'" class="space-y-4" x-transition>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Jenis Kartu Identitas yang Diterima</label>
                                <input type="text" name="identity_card_name" placeholder="Contoh: KTP Asli / SIM Asli" class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                            </div>
                        </div>

                        <!-- Money Deposit inputs -->
                        <div x-show="depositType == 'money'" class="space-y-4" x-transition>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Jumlah Deposito Uang (Rp)</label>
                                <input type="number" name="deposit_amount" placeholder="Jumlah Deposit, Contoh: 200000" class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end gap-4 border-t border-slate-100 dark:border-slate-800 pt-6">
                        <a href="{{ route('reservations.index') }}" class="border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-300 px-6 py-2.5 rounded-xl transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-xl transition-all shadow-md hover:shadow-lg font-bold">
                            Check-In & Terbitkan Invoice
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
