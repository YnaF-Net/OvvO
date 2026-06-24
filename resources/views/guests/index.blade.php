<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-100 leading-tight">
                {{ __('Daftar Tamu') }}
            </h2>
            <a href="{{ route('guests.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg flex items-center gap-2">
                <i class="fa-solid fa-user-plus"></i>
                <span>Daftar Tamu Baru</span>
            </a>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-6 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 p-4 rounded-xl flex items-center gap-3">
            <i class="fa-solid fa-circle-check text-xl"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="glass-card rounded-2xl p-6 mb-6">
        <form action="{{ route('guests.index') }}" method="GET" class="flex gap-4">
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-3.5 text-slate-400"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama tamu, nomor identitas, atau telepon..." class="w-full pl-11 pr-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-colors">
            </div>
            <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-white px-6 py-2.5 rounded-xl transition-colors">
                Cari
            </button>
            @if($search)
                <a href="{{ route('guests.index') }}" class="border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-300 px-4 py-2.5 rounded-xl transition-colors flex items-center justify-center">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="glass-card rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 dark:border-slate-800 text-slate-400 text-sm font-semibold uppercase bg-slate-50/50 dark:bg-slate-900/50">
                        <th class="px-6 py-4">Nama Tamu</th>
                        <th class="px-6 py-4">Nomor Identitas (KTP/Passport)</th>
                        <th class="px-6 py-4">Kebangsaan</th>
                        <th class="px-6 py-4">Telepon / HP</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                    @forelse ($guests as $guest)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/20 transition-colors">
                            <td class="px-6 py-4 font-semibold text-slate-800 dark:text-white">
                                {{ $guest->full_name }}
                                @if($guest->member_card_no)
                                    <span class="ml-2 bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 text-xs px-2 py-0.5 rounded-full font-normal">Member</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-mono text-sm">{{ $guest->identity_number }}</td>
                            <td class="px-6 py-4">{{ $guest->nationality ?? 'Indonesia' }}</td>
                            <td class="px-6 py-4">{{ $guest->phone }}</td>
                            <td class="px-6 py-4 text-sm">{{ $guest->email ?? '-' }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('guests.print', $guest->id) }}" target="_blank" class="inline-flex items-center gap-1.5 text-slate-600 dark:text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-400 text-sm font-medium transition-colors" title="Cetak Formulir Pendaftaran">
                                    <i class="fa-solid fa-print"></i>
                                    <span>Formulir</span>
                                </a>
                                <a href="{{ route('guests.edit', $guest->id) }}" class="inline-flex items-center gap-1.5 text-slate-600 dark:text-slate-400 hover:text-amber-600 dark:hover:text-amber-400 text-sm font-medium transition-colors">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    <span>Edit</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-400">
                                <i class="fa-solid fa-users-slash text-4xl mb-3 block"></i>
                                Tidak ada data tamu ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($guests->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50">
                {{ $guests->appends(['search' => $search])->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
