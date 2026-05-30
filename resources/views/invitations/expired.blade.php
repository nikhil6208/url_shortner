<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="text-center">
            <h1 class="text-xl font-semibold text-gray-800">Invitation expired</h1>
            <p class="mt-2 text-sm text-gray-600">
                This invitation to join
                <span class="font-semibold">{{ $invitation->company->name }}</span>
                has expired. Please ask {{ $invitation->invitedBy->name }} to send a new one.
            </p>

            <a href="{{ route('login') }}"
               class="inline-flex items-center mt-6 px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                Go to login
            </a>
        </div>
    </x-authentication-card>
</x-guest-layout>
