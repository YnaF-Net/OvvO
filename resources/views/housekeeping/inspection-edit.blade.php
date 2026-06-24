<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-100 leading-tight">
            {{ __('Form Inspeksi Kamar Checkout') }}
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
        <!-- Guest & Room details -->
        <div class="lg:col-span-1">
            <div class="glass-card rounded-2xl p-6">
                <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-4">Informasi Checkout</h3>
                <div class="space-y-4 text-slate-800 dark:text-slate-200">
                    <div>
                        <span class="text-xs text-slate-400 block">Kamar</span>
                        <strong class="text-lg">Kamar {{ $inspection->reservation->room->room_number }}</strong>
                        <span class="block text-xs text-slate-500">{{ $inspection->reservation->room->roomType->name }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 block">Tamu</span>
                        <strong>{{ $inspection->reservation->guest->full_name }}</strong>
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 block">Nomor Booking</span>
                        <span class="font-mono text-sm font-semibold text-indigo-600 dark:text-indigo-400">{{ $inspection->reservation->booking_number }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Inspection Form -->
        <div class="lg:col-span-2">
            <div class="glass-card rounded-2xl p-8">
                <form action="{{ route('housekeeping.submit-inspection', $inspection->id) }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Kondisi Kamar <span class="text-rose-500">*</span></label>
                        <select name="room_condition" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                            <option value="Sangat Baik">Sangat Baik (Excellent)</option>
                            <option value="Baik / Bersih">Baik / Bersih (Good / Clean)</option>
                            <option value="Perlu Perbaikan Ringan">Perlu Perbaikan Ringan (Minor Fixes Needed)</option>
                            <option value="Kotor / Rusak">Kotor / Rusak (Dirty / Damaged)</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Barang Hilang (Jika Ada)</label>
                            <input type="text" name="missing_items" placeholder="Contoh: 1 Handuk mandi, 1 Gantungan baju" class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Kerusakan Fasilitas (Jika Ada)</label>
                            <input type="text" name="damages" placeholder="Contoh: Gelas pecah, Remote TV rusak" class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Biaya Denda / Charge Tambahan (Rp)</label>
                        <div class="flex items-center gap-3">
                            <input type="number" name="extra_charge" value="0" min="0" class="w-48 px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm font-bold text-slate-850">
                            <span class="text-xs text-slate-400 dark:text-slate-500">Masukkan 0 jika tidak ada denda tambahan.</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Catatan Inspeksi</label>
                        <textarea name="notes" rows="3" placeholder="Masukkan catatan tambahan mengenai kondisi kamar..." class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm"></textarea>
                    </div>

                    <div class="flex justify-end gap-4 border-t border-slate-100 dark:border-slate-800 pt-6">
                        <a href="{{ route('housekeeping.dashboard') }}" class="border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-300 px-6 py-2.5 rounded-xl transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-6 py-2.5 rounded-xl transition-all shadow-md hover:shadow-lg font-bold">
                            Simpan & Setujui Inspeksi (ACC)
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
