<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-100 leading-tight">
                {{ __('Status & Kartu Kamar') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('reservations.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg flex items-center gap-2 text-sm font-semibold">
                    <i class="fa-solid fa-plus"></i>
                    <span>Buat Reservasi</span>
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Filters Section -->
    <div class="glass-card rounded-2xl p-6 mb-6">
        <form action="{{ route('reservations.rooms') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Tipe Kamar</label>
                <select name="room_type_id" class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                    <option value="">Semua Tipe Kamar</option>
                    @foreach($roomTypes as $type)
                        <option value="{{ $type->id }}" {{ $typeId == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Status Kamar</label>
                <select name="status" class="w-full px-4 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                    <option value="">Semua Status</option>
                    <option value="Available" {{ $status == 'Available' ? 'selected' : '' }}>Available (Tersedia)</option>
                    <option value="Reserved" {{ $status == 'Reserved' ? 'selected' : '' }}>Reserved (Dipesan)</option>
                    <option value="Occupied" {{ $status == 'Occupied' ? 'selected' : '' }}>Occupied (Terisi)</option>
                    <option value="Dirty" {{ $status == 'Dirty' ? 'selected' : '' }}>Dirty (Kotor)</option>
                    <option value="Maintenance" {{ $status == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-slate-800 hover:bg-slate-700 text-white py-2 px-4 rounded-xl transition-colors text-sm font-semibold h-[42px] flex items-center justify-center gap-2">
                    <i class="fa-solid fa-filter"></i>
                    <span>Terapkan Filter</span>
                </button>
                @if($status || $typeId)
                    <a href="{{ route('reservations.rooms') }}" class="border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-300 py-2 px-4 rounded-xl transition-colors text-sm font-semibold h-[42px] flex items-center justify-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Room Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($rooms as $room)
            <div class="glass-card rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 flex flex-col border border-slate-100 dark:border-slate-800/80">
                <!-- Card Header -->
                <div class="p-6 pb-4 flex justify-between items-start border-b border-slate-50 dark:border-slate-800/50">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-2xl font-black text-slate-800 dark:text-white">Kamar {{ $room->room_number }}</span>
                            <span class="text-xs text-slate-400 bg-slate-100 dark:bg-slate-800 px-2 py-0.5 rounded-full font-medium">Lantai {{ $room->floor }}</span>
                        </div>
                        <span class="text-sm font-semibold text-indigo-600 dark:text-indigo-400 block mt-1">{{ $room->roomType->name }}</span>
                    </div>

                    <!-- Room Status Badges -->
                    @php
                        $statusClass = match(true) {
                            $room->status == 'Available' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/20 dark:text-emerald-400 dark:border-emerald-800',
                            $room->status == 'Occupied' => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-950/20 dark:text-rose-400 dark:border-rose-800',
                            $room->status == 'Reserved' => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/20 dark:text-blue-400 dark:border-blue-800',
                            $room->status == 'Dirty' => 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/20 dark:text-amber-400 dark:border-amber-800',
                            default => 'bg-slate-50 text-slate-700 border-slate-200 dark:bg-slate-950/20 dark:text-slate-400 dark:border-slate-800',
                        };
                    @endphp
                    <span class="border {{ $statusClass }} text-xs font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                        {{ $room->status }}
                    </span>
                </div>

                <!-- Card Body -->
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <!-- Pricing -->
                        <div class="mb-4">
                            <span class="text-xs text-slate-400 dark:text-slate-500 uppercase tracking-wider block">Harga per Malam</span>
                            <span class="text-xl font-bold text-slate-800 dark:text-slate-200">Rp {{ number_format($room->roomType->base_price, 0, ',', '.') }}</span>
                        </div>

                        <!-- Description -->
                        <p class="text-sm text-slate-500 dark:text-slate-400 line-clamp-2 mb-4 leading-relaxed">
                            {{ $room->roomType->description }}
                        </p>

                        <!-- Facilities -->
                        @if($room->roomType->name)
                            <div class="mb-6">
                                <span class="text-xs text-slate-400 dark:text-slate-500 uppercase tracking-wider block mb-2">Fasilitas Kamar</span>
                                <div class="flex flex-wrap gap-1.5">
                                    @php
                                        // Standard facilities based on room type
                                        $facilities = match($room->roomType->name) {
                                            'Standard Room' => ['Queen Bed', 'AC', 'TV', 'WiFi', 'Bathroom'],
                                            'Deluxe Room' => ['Queen Bed', 'Smart TV', 'AC', 'WiFi', 'Air Panas', 'Mini Refrigerator'],
                                            'Superior Room' => ['King Bed', 'Smart TV', 'AC', 'WiFi', 'Mini Fridge', 'Coffee Maker'],
                                            'Studio Room' => ['Living Area', 'Kitchenette', 'Smart TV', 'WiFi', 'AC'],
                                            'Suite Room' => ['Living Room', 'King Bed', 'Bathtub', 'Smart TV', 'Mini Bar', 'Coffee Maker'],
                                            'Connecting Room' => ['2 Kamar Terhubung', '2 Bathroom', 'Smart TV', 'WiFi', 'AC'],
                                            default => ['AC', 'WiFi', 'TV'],
                                        };
                                    @endphp
                                    @foreach($facilities as $facility)
                                        <span class="text-xs bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-100 dark:border-slate-700/50 px-2 py-0.5 rounded-lg flex items-center gap-1">
                                            <i class="fa-solid fa-circle text-[6px] text-slate-400"></i>
                                            {{ $facility }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Card Actions -->
                    <div class="pt-4 border-t border-slate-50 dark:border-slate-800/50">
                        @if($room->status == 'Available')
                            <a href="{{ route('reservations.create', ['room_id' => $room->id]) }}" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 px-4 rounded-xl text-sm font-semibold transition-colors block text-center">
                                Booking / Reservasi
                            </a>
                        @elseif($room->status == 'Reserved')
                            @php
                                $res = $room->reservations()->where('status', 'Reserved')->latest()->first();
                            @endphp
                            @if($res)
                                <a href="{{ route('reservations.checkin.form', $res->id) }}" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-xl text-sm font-semibold transition-colors block text-center">
                                    Proses Check-In
                                </a>
                            @else
                                <span class="w-full bg-slate-100 dark:bg-slate-800 text-slate-400 py-2 px-4 rounded-xl text-sm font-semibold block text-center cursor-not-allowed">
                                    Dipesan
                                </span>
                            @endif
                        @elseif($room->status == 'Occupied')
                            @php
                                $res = $room->reservations()->whereIn('status', ['CheckedIn', 'Occupied', 'InspectionPending', 'InspectionApproved'])->latest()->first();
                            @endphp
                            @if($res)
                                @if($res->status == 'CheckedIn' || $res->status == 'Occupied')
                                    <form action="{{ route('reservations.request-inspection', $res->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full bg-rose-600 hover:bg-rose-700 text-white py-2 px-4 rounded-xl text-sm font-semibold transition-colors block text-center">
                                            Minta Inspeksi Checkout
                                        </button>
                                    </form>
                                @elseif($res->status == 'InspectionPending')
                                    <button class="w-full bg-amber-500 text-white py-2 px-4 rounded-xl text-sm font-semibold cursor-not-allowed block text-center" disabled>
                                        <i class="fa-solid fa-spinner fa-spin mr-1"></i> Menunggu Inspeksi HK
                                    </button>
                                @elseif($res->status == 'InspectionApproved')
                                    <form action="{{ route('reservations.checkout', $res->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-2 px-4 rounded-xl text-sm font-semibold transition-colors block text-center">
                                            Selesaikan Checkout
                                        </button>
                                    </form>
                                @endif
                            @else
                                <span class="w-full bg-slate-100 dark:bg-slate-800 text-slate-400 py-2 px-4 rounded-xl text-sm font-semibold block text-center cursor-not-allowed">
                                    Sedang Ditempati
                                </span>
                            @endif
                        @elseif($room->status == 'Dirty')
                            <div class="text-center py-2 px-4 bg-amber-50 dark:bg-amber-950/20 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-800 rounded-xl text-xs font-bold uppercase tracking-wider">
                                <i class="fa-solid fa-broom mr-1"></i> Perlu Dibersihkan HK
                            </div>
                        @else
                            <span class="w-full bg-slate-100 dark:bg-slate-800 text-slate-400 py-2 px-4 rounded-xl text-sm font-semibold block text-center cursor-not-allowed">
                                Tidak Tersedia
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 text-slate-400">
                <i class="fa-solid fa-door-closed text-5xl mb-3 block"></i>
                Tidak ada kamar ditemukan untuk filter yang dipilih.
            </div>
        @endforelse
    </div>
</x-app-layout>
