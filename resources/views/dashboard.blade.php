<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-100 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        @role('Administrator')
            @include('dashboard.admin')
        @endrole

        @role('Front Office')
            @include('dashboard.fo')
        @endrole

        @role('Housekeeping')
            @include('dashboard.hk')
        @endrole

        @role('FnB')
            @include('dashboard.fnb')
        @endrole
    </div>
</x-app-layout>
