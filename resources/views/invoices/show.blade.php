<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-100 leading-tight">
                {{ __('Invoice Detail') }}
            </h2>
            <button onclick="window.print()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl transition-all shadow-md hover:shadow-lg flex items-center gap-2 text-sm font-semibold print:hidden">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Invoice</span>
            </button>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-6 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 p-4 rounded-xl flex items-center gap-3 print:hidden">
            <i class="fa-solid fa-circle-check text-xl"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="glass-card rounded-2xl p-8 max-w-4xl mx-auto border border-slate-100 dark:border-slate-850/80 shadow-md">
        <!-- Invoice Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 border-b border-slate-100 dark:border-slate-800 pb-8 mb-8">
            <div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-lg shadow-md">
                        <i class="fa-solid fa-hotel"></i>
                    </div>
                    <div>
                        <span class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-600 to-purple-600 dark:from-indigo-400 dark:to-purple-400">hotel_OvvO</span>
                        <span class="block text-xs text-slate-400">Jakarta Pusat</span>
                    </div>
                </div>
            </div>
            
            <div class="text-left md:text-right">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white uppercase tracking-wider">INVOICE</h3>
                <span class="font-mono text-sm block text-indigo-600 dark:text-indigo-400 mt-1">{{ $invoice->invoice_number }}</span>
                <span class="text-xs text-slate-400 block mt-1">Tanggal: {{ $invoice->created_at->format('d M Y H:i') }}</span>
                
                @php
                    $statusColor = $invoice->status == 'Paid' 
                        ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/20 dark:text-emerald-400 dark:border-emerald-800' 
                        : 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/20 dark:text-rose-400 dark:border-rose-800';
                @endphp
                <span class="border {{ $statusColor }} text-[10px] font-black px-2.5 py-0.5 rounded-full uppercase tracking-wider inline-block mt-2">
                    {{ $invoice->status == 'Paid' ? 'LUNAS' : 'BELUM DIBAYAR' }}
                </span>
            </div>
        </div>

        <!-- Billing Info -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 text-sm text-slate-600 dark:text-slate-400">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-2">Ditagihkan Kepada:</span>
                <strong class="text-slate-800 dark:text-white text-base block">{{ $invoice->reservation->guest->full_name }}</strong>
                <span>No. Identitas: {{ $invoice->reservation->guest->identity_number }}</span><br>
                <span>Telepon: {{ $invoice->reservation->guest->phone }}</span><br>
                <span>Email: {{ $invoice->reservation->guest->email ?? '-' }}</span>
            </div>
            
            <div class="text-left md:text-right">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-2">Detail Kamar & Booking:</span>
                <strong class="text-slate-800 dark:text-white block">Kamar {{ $invoice->reservation->room->room_number }}</strong>
                <span>Tipe: {{ $invoice->reservation->room->roomType->name }}</span><br>
                <span>Booking No: {{ $invoice->reservation->booking_number }}</span><br>
                <span>Masa Inap: {{ $invoice->reservation->checkin_date->format('d M Y') }} s/d {{ $invoice->reservation->checkout_date->format('d M Y') }} ({{ $invoice->reservation->total_night }} Malam)</span>
            </div>
        </div>

        <!-- Invoice Items Table -->
        <div class="border border-slate-100 dark:border-slate-800 rounded-xl overflow-hidden mb-8">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-900/50 text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-100 dark:border-slate-800">
                        <th class="px-6 py-4">Deskripsi Layanan</th>
                        <th class="px-6 py-4 text-center">Jumlah (Qty)</th>
                        <th class="px-6 py-4 text-right">Harga Satuan</th>
                        <th class="px-6 py-4 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                    @foreach($invoice->items as $item)
                        <tr class="hover:bg-slate-50/30 dark:hover:bg-slate-800/10 transition-colors">
                            <td class="px-6 py-4 font-medium">{{ str_ireplace('ayla', 'OvvO', $item->description) }}</td>
                            <td class="px-6 py-4 text-center font-mono">{{ $item->qty }}</td>
                            <td class="px-6 py-4 text-right font-mono">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right font-mono font-bold text-slate-800 dark:text-slate-200">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Financial Summary -->
        <div class="flex flex-col md:flex-row justify-between items-start gap-6 border-b border-slate-100 dark:border-slate-800 pb-8 mb-8 text-sm">
            <div>
                <!-- Add-on detail notes if any -->
                @if($invoice->invoice_type == 'room' && $invoice->reservation->checkin)
                    <div class="bg-slate-50 dark:bg-slate-900/50 p-4 rounded-xl text-xs max-w-sm">
                        <strong class="block mb-1 text-slate-700 dark:text-slate-300 uppercase tracking-wider text-[10px]">Informasi Deposit Jaminan:</strong>
                        @if($invoice->reservation->checkin->deposit_type == 'identity_card')
                            <span>Kartu Identitas ditahan: <strong>{{ $invoice->reservation->checkin->identity_card_name }}</strong></span>
                        @elseif($invoice->reservation->checkin->deposit_type == 'money')
                            <span>Deposit uang di awal: <strong>Rp {{ number_format($invoice->reservation->checkin->deposit_amount, 0, ',', '.') }}</strong></span>
                        @else
                            <span>Tanpa jaminan / deposit.</span>
                        @endif
                    </div>
                @endif
            </div>

            <div class="w-full md:w-80 space-y-2 text-right">
                <div class="flex justify-between">
                    <span class="text-slate-400">Subtotal:</span>
                    <strong class="font-mono text-slate-700 dark:text-slate-300">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Pajak (10%):</span>
                    <strong class="font-mono text-slate-700 dark:text-slate-300">Rp {{ number_format($invoice->tax, 0, ',', '.') }}</strong>
                </div>
                <div class="flex justify-between text-lg font-black text-slate-800 dark:text-white pt-2 border-t border-slate-100 dark:border-slate-850">
                    <span>Grand Total:</span>
                    <span class="font-mono text-indigo-600 dark:text-indigo-400">Rp {{ number_format($invoice->grand_total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Payment logs & Payment forms -->
        <div>
            @if($invoice->status == 'Paid')
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Informasi Pembayaran</h3>
                <div class="bg-emerald-50/50 dark:bg-emerald-950/20 border border-emerald-100 dark:border-emerald-900/50 p-4 rounded-xl text-sm">
                    @foreach($invoice->payments as $payment)
                        <div class="flex justify-between items-center text-emerald-800 dark:text-emerald-400">
                            <div>
                                <i class="fa-solid fa-credit-card mr-2"></i>
                                <span>Dibayar dengan <strong>{{ $payment->payment_method }}</strong></span>
                            </div>
                            <span class="font-mono font-bold">Lunas - Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                        </div>
                        <span class="block text-xs text-emerald-600/80 dark:text-emerald-400/60 mt-1 ml-6">Pada: {{ $payment->payment_date->format('d M Y H:i') }}</span>
                    @endforeach
                </div>
            @else
                <!-- Settle Payment Form (Only visible for Unpaid Invoices, mostly Laundry and F&B) -->
                <div class="bg-rose-50/50 dark:bg-rose-950/10 border border-rose-100 dark:border-rose-900/50 p-6 rounded-xl print:hidden">
                    <h3 class="text-sm font-semibold text-rose-800 dark:text-rose-400 mb-4 uppercase tracking-wider">Proses Settle Pembayaran</h3>
                    <form action="{{ route('invoices.pay', $invoice->id) }}" method="POST">
                        @csrf
                        <div class="flex flex-col md:flex-row gap-4 items-end">
                            <div class="flex-grow w-full">
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-2">Pilih Metode Pembayaran</label>
                                <select name="payment_method" required class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                                    <option value="Cash">Cash (Tunai)</option>
                                    <option value="Transfer Bank">Transfer Bank</option>
                                    <option value="QRIS">QRIS</option>
                                    <option value="Credit Card">Credit Card</option>
                                </select>
                            </div>
                            <button type="submit" class="w-full md:w-auto bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-2 rounded-xl transition-all shadow-md hover:shadow-lg h-[42px] flex items-center justify-center gap-2">
                                <i class="fa-solid fa-cash-register"></i>
                                <span>Bayar Sekarang</span>
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <!-- Print Stylesheet Overrides -->
    <style>
        @media print {
            body {
                background-color: white !important;
                color: black !important;
                padding: 0 !important;
            }
            .print\:hidden, header, aside, nav, .print-btn, button {
                display: none !important;
            }
            .glass-card {
                border: none !important;
                background: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                max-width: 100% !important;
                margin: 0 !important;
            }
        }
    </style>
</x-app-layout>
