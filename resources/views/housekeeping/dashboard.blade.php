<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-100 leading-tight">
            {{ __('Dashboard & Operasional Housekeeping') }}
        </h2>
    </x-slot>

    @include('dashboard.hk')
</x-app-layout>
