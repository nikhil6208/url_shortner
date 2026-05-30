<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            @if (auth()->user())
                <div class="text-sm text-gray-500">
                    Signed in as
                    <span class="font-medium text-gray-700">{{ auth()->user()->name }}</span>
                    &middot;
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                        {{ auth()->user()->role->label() }}
                    </span>
                    @if (auth()->user()->company)
                        &middot; {{ auth()->user()->company->name }}
                    @endif
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <livewire:invitations-manager />
            <livewire:short-urls-manager />
        </div>
    </div>
</x-app-layout>
