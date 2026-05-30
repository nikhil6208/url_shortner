<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="mb-6 text-center">
            <h1 class="text-xl font-semibold text-gray-800">
                Join {{ $invitation->company->name }}
            </h1>
            <p class="mt-2 text-sm text-gray-600">
                {{ $invitation->invitedBy->name }} invited you ({{ $invitation->email }})
                as a <span class="font-semibold">{{ $invitation->role->label() }}</span>.
            </p>
        </div>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('invitations.accept', $invitation->token) }}">
            @csrf

            <div>
                <x-label for="name" value="Your name" />
                <x-input id="name" class="block mt-1 w-full" type="text" name="name"
                         :value="old('name')" required autofocus autocomplete="name" />
            </div>

            <div class="mt-4">
                <x-label value="Email" />
                <x-input class="block mt-1 w-full bg-gray-100" type="email"
                         :value="$invitation->email" disabled />
            </div>

            <div class="mt-4">
                <x-label for="password" value="Password" />
                <x-input id="password" class="block mt-1 w-full" type="password"
                         name="password" required autocomplete="new-password" />
            </div>

            <div class="mt-4">
                <x-label for="password_confirmation" value="Confirm password" />
                <x-input id="password_confirmation" class="block mt-1 w-full" type="password"
                         name="password_confirmation" required autocomplete="new-password" />
            </div>

            <div class="flex items-center justify-end mt-6">
                <x-button>
                    Accept Invitation
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
