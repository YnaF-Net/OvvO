<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-100 leading-tight">
            {{ __('Pemesanan Makanan & Minuman Kamar') }}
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

    <div class="glass-card rounded-2xl p-8 max-w-4xl mx-auto">
        <form action="{{ route('fnb.place-order') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Select Guest & Room -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Pilih Kamar & Tamu <span class="text-rose-500">*</span></label>
                <select name="reservation_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors text-sm">
                    <option value="" disabled selected>Pilih Kamar / Tamu Aktif</option>
                    @foreach($reservations as $res)
                        <option value="{{ $res->id }}" {{ old('reservation_id') == $res->id ? 'selected' : '' }}>
                            Kamar {{ $res->room->room_number }} - {{ $res->guest->full_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Grouped Menu selection -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-4">Daftar Menu Makanan & Minuman</label>
                
                <div class="space-y-8">
                    @php $globalIndex = 0; @endphp
                    @foreach($categories as $category)
                        <div>
                            <h4 class="text-sm font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider border-b border-indigo-100 dark:border-indigo-900/50 pb-1 mb-3">
                                {{ $category->name }}
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($category->foodMenus as $menu)
                                    <div x-data="{ checked: false }" class="flex items-center justify-between border border-slate-100 dark:border-slate-800 p-4 rounded-xl hover:bg-slate-50 dark:hover:bg-slate-900/50 transition-colors">
                                        <div class="flex items-center gap-3">
                                            <input type="checkbox" name="items[{{ $globalIndex }}][menu_id]" value="{{ $menu->id }}" x-model="checked" class="rounded text-indigo-600 focus:ring-indigo-500">
                                            <div>
                                                <span class="font-semibold block text-slate-850 dark:text-white">{{ str_ireplace('ayla', 'OvvO', $menu->menu_name) }}</span>
                                                <span class="text-xs text-slate-400">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                        <div x-show="checked" class="flex items-center gap-2" x-transition>
                                            <label class="text-xs text-slate-400">Qty:</label>
                                            <input type="number" name="items[{{ $globalIndex }}][qty]" value="1" min="1" :disabled="!checked" class="w-16 px-2 py-1 border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 rounded-lg text-sm text-center">
                                        </div>
                                    </div>
                                    @php $globalIndex++; @endphp
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-4 border-t border-slate-100 dark:border-slate-800 pt-6">
                <a href="{{ route('dashboard') }}" class="border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-300 px-6 py-2.5 rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl transition-all shadow-md hover:shadow-lg font-semibold">
                    Kirim Pesanan ke FnB
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
