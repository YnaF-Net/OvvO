@if (session('success') && !request()->routeIs('housekeeping.dashboard'))
    <div class="mb-6 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 p-4 rounded-xl flex items-center gap-3">
        <i class="fa-solid fa-circle-check text-xl"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<!-- Alert / Task Notification section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Room Inspections tasks -->
    <div class="glass-card rounded-2xl p-6 border border-slate-100 dark:border-slate-800">
        <h3 class="text-sm font-bold text-rose-800 dark:text-rose-450 uppercase tracking-wider mb-4 flex items-center gap-2">
            <i class="fa-solid fa-bell-concierge"></i>
            <span>Tugas Inspeksi Kamar (Checkout)</span>
        </h3>
        
        <div class="space-y-4">
            @forelse($pendingInspections as $ins)
                <div class="bg-rose-50/50 dark:bg-rose-950/10 border border-rose-100 dark:border-rose-900/50 p-4 rounded-xl flex justify-between items-center gap-4">
                    <div>
                        <strong class="text-slate-800 dark:text-white block">Kamar {{ $ins->reservation->room->room_number }}</strong>
                        <span class="text-xs text-slate-500 block">Tamu: {{ $ins->reservation->guest->full_name }}</span>
                        <span class="text-[10px] text-slate-400 block font-mono">Booking: {{ $ins->reservation->booking_number }}</span>
                    </div>
                    <a href="{{ route('housekeeping.edit-inspection', $ins->id) }}" class="bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all shadow-md hover:shadow-lg">
                        Mulai Inspeksi
                    </a>
                </div>
            @empty
                <div class="text-center py-6 text-slate-400 text-xs italic">
                    Tidak ada permintaan inspeksi kamar saat ini.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Laundry Requests Tasks -->
    <div class="glass-card rounded-2xl p-6 border border-slate-100 dark:border-slate-800">
        <h3 class="text-sm font-bold text-indigo-800 dark:text-indigo-400 uppercase tracking-wider mb-4 flex items-center gap-2">
            <i class="fa-solid fa-shirt"></i>
            <span>Antrean Laundry Masuk</span>
        </h3>

        <div class="space-y-4">
            @forelse($pendingLaundry as $req)
                <div class="bg-indigo-50/50 dark:bg-indigo-950/10 border border-indigo-100 dark:border-indigo-900/50 p-4 rounded-xl space-y-3">
                    <div class="flex justify-between items-start">
                        <div>
                            <strong class="text-slate-800 dark:text-white block">Kamar {{ $req->reservation->room->room_number }} ({{ $req->reservation->guest->full_name }})</strong>
                            <span class="text-xs text-slate-400 font-mono">{{ $req->request_date->format('H:i') }} | Invoice: {{ $req->invoice->invoice_number ?? '-' }}</span>
                        </div>
                        
                        <form action="{{ route('housekeeping.update-laundry-status', $req->id) }}" method="POST">
                            @csrf
                            <button type="submit" name="status" value="Processing" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors">
                                Proses Cuci
                            </button>
                        </form>
                    </div>
                    
                    <div class="text-xs text-slate-500 bg-white dark:bg-slate-900/60 p-2 rounded-lg border border-slate-100 dark:border-slate-850">
                        <strong>Detail Pakaian:</strong>
                        <p class="mt-1">{{ $req->invoice->items()->first()->description ?? 'Tidak ada rincian pakaian' }}</p>
                    </div>
                </div>
            @empty
                <div class="text-center py-6 text-slate-400 text-xs italic">
                    Tidak ada permintaan laundry masuk saat ini.
                </div>
            @endforelse

            <!-- Active processing laundry -->
            @if($activeLaundry->count() > 0)
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-6 mb-2">Laundry Sedang Diproses / Diantar:</h4>
                <div class="space-y-3">
                    @foreach($activeLaundry as $req)
                        <div class="border border-slate-100 dark:border-slate-800 p-3 rounded-xl flex justify-between items-center text-xs">
                            <div>
                                <strong class="text-slate-800 dark:text-white">Kamar {{ $req->reservation->room->room_number }}</strong>
                                <span class="text-slate-400"> ({{ $req->status }})</span>
                            </div>
                            <form action="{{ route('housekeeping.update-laundry-status', $req->id) }}" method="POST">
                                @csrf
                                @if($req->status == 'Processing')
                                    <button type="submit" name="status" value="Delivered" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-2.5 py-1 rounded-lg">
                                        Antar Kembali (Deliver)
                                    </button>
                                @elseif($req->status == 'Delivered')
                                    <button type="submit" name="status" value="Completed" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-2.5 py-1 rounded-lg">
                                        Selesaikan (Complete)
                                    </button>
                                @endif
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Room cleaner and status logs -->
<div class="glass-card rounded-2xl p-6">
    <h3 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-6 flex items-center gap-2">
        <i class="fa-solid fa-list-check"></i>
        <span>Daftar Kamar & Status Housekeeping</span>
    </h3>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($rooms as $room)
            <div class="border border-slate-100 dark:border-slate-800 rounded-2xl p-6 hover:shadow-md transition-all flex flex-col justify-between">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <span class="text-lg font-bold text-slate-800 dark:text-white block">Kamar {{ $room->room_number }}</span>
                        <span class="text-xs text-slate-400 block mt-0.5">{{ $room->roomType->name }}</span>
                    </div>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500">
                        Floor {{ $room->floor }}
                    </span>
                </div>

                <!-- Room clean status -->
                <div class="mb-4">
                    <span class="text-xs text-slate-400 block mb-1">Status Saat Ini:</span>
                    @php
                        $badge = match(true) {
                            $room->status == 'Available' => 'bg-emerald-50 text-emerald-700 border-emerald-100 dark:bg-emerald-950/20 dark:text-emerald-400',
                            $room->status == 'Occupied' => 'bg-rose-50 text-rose-700 border-rose-100 dark:bg-rose-950/20 dark:text-rose-400',
                            $room->status == 'Reserved' => 'bg-blue-50 text-blue-700 border-blue-100 dark:bg-blue-950/20 dark:text-blue-400',
                            $room->status == 'Dirty' => 'bg-amber-50 text-amber-700 border-amber-100 dark:bg-amber-950/20 dark:text-amber-400',
                            default => 'bg-slate-50 text-slate-700 border-slate-100 dark:bg-slate-800 dark:text-slate-300',
                        };
                    @endphp
                    <span class="border {{ $badge }} text-xs font-bold px-2 py-1 rounded-lg inline-block uppercase tracking-wider">
                        {{ $room->status }}
                    </span>
                </div>

                <!-- Update status dropdown with 25 statuses -->
                <div class="pt-4 border-t border-slate-50 dark:border-slate-800/50">
                    <form action="{{ route('housekeeping.update-room-status', $room->id) }}" method="POST" class="flex gap-2">
                        @csrf
                        <select name="status" class="flex-1 px-3 py-1.5 border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 rounded-lg text-xs text-slate-800 dark:text-slate-200">
                            @foreach($statuses as $st)
                                <option value="{{ $st }}" {{ $room->status == $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition-colors">
                            Update
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
