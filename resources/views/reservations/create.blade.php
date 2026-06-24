<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-100 leading-tight">
            {{ __('Buat Reservasi Kamar') }}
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

    <div class="glass-card rounded-2xl p-8 max-w-3xl mx-auto">
        <form action="{{ route('reservations.store') }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300">Pilih Tamu <span class="text-rose-500">*</span></label>
                    <a href="{{ route('guests.create') }}" class="text-xs text-indigo-600 dark:text-indigo-400 hover:underline">
                        <i class="fa-solid fa-user-plus mr-1"></i>Daftarkan Tamu Baru
                    </a>
                </div>
                <select name="guest_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                    <option value="" disabled selected>Pilih Tamu</option>
                    @foreach($guests as $guest)
                        <option value="{{ $guest->id }}" {{ old('guest_id') == $guest->id ? 'selected' : '' }}>
                            {{ $guest->full_name }} ({{ $guest->identity_number }}) - {{ $guest->phone }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Pilih Kamar (Tersedia) <span class="text-rose-500">*</span></label>
                <select name="room_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                    <option value="" disabled selected>Pilih Kamar</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" {{ (old('room_id') == $room->id || $selectedRoomId == $room->id) ? 'selected' : '' }}>
                            Kamar {{ $room->room_number }} (Floor {{ $room->floor }} - {{ $room->roomType->name }} - Rp {{ number_format($room->roomType->base_price, 0, ',', '.') }}/malam)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Tanggal Check In <span class="text-rose-500">*</span></label>
                    <input type="date" name="checkin_date" value="{{ old('checkin_date', date('Y-m-d')) }}" required class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Tanggal Check Out <span class="text-rose-500">*</span></label>
                    <input type="date" name="checkout_date" value="{{ old('checkout_date', date('Y-m-d', strtotime('+1 day'))) }}" required class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                </div>
            </div>

            <h3 class="text-lg font-bold text-slate-800 dark:text-white border-b border-slate-100 dark:border-slate-800 pb-2 pt-4">Layanan Tambahan (Add-ons)</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Jumlah Extra Bed</label>
                    <div class="flex items-center gap-3">
                        <input type="number" name="extra_bed_qty" value="{{ old('extra_bed_qty', 0) }}" min="0" max="3" class="w-24 px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                        <span class="text-xs text-slate-400 dark:text-slate-500">+Rp 150.000 / malam / unit</span>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Jumlah Extra Breakfast</label>
                    <div class="flex items-center gap-3">
                        <input type="number" name="extra_breakfast_qty" value="{{ old('extra_breakfast_qty', 0) }}" min="0" max="6" class="w-24 px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                        <span class="text-xs text-slate-400 dark:text-slate-500">+Rp 50.000 / malam / pax</span>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-4 border-t border-slate-100 dark:border-slate-800 pt-6">
                <a href="{{ route('reservations.index') }}" class="border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-300 px-6 py-2.5 rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl transition-all shadow-md hover:shadow-lg">
                    Simpan Reservasi
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
