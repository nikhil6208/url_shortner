<div class="space-y-6">
    @if (session('status'))
        <div class="rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
            {{ session('status') }}
        </div>
    @endif

    {{-- SuperAdmin: onboard a new company --}}
    @if ($authUser?->isSuperAdmin())
        <section class="bg-white shadow rounded-lg p-6">
            <header class="mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Onboard a new company</h3>
                <p class="text-sm text-gray-500">
                    Create a new company and invite its first Admin.
                </p>
            </header>

            <form wire:submit="inviteToNewCompany" class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-label for="companyName" value="Company name" />
                    <x-input id="companyName" type="text" class="mt-1 block w-full"
                             wire:model="companyName" placeholder="Globex Corp" />
                    <x-input-error for="companyName" class="mt-2" />
                </div>

                <div>
                    <x-label for="newCompanyEmail" value="Admin email" />
                    <x-input id="newCompanyEmail" type="email" class="mt-1 block w-full"
                             wire:model="newCompanyEmail" placeholder="admin@globex.test" />
                    <x-input-error for="newCompanyEmail" class="mt-2" />
                </div>

                <div class="sm:col-span-2 flex items-center justify-end gap-3">
                    <span wire:loading wire:target="inviteToNewCompany" class="text-sm text-gray-500">
                        Sending&hellip;
                    </span>
                    <x-button type="submit">
                        Create &amp; invite Admin
                    </x-button>
                </div>
            </form>
        </section>
    @endif

    {{-- Admin (or SuperAdmin with a company): invite into existing company --}}
    @if ($authUser?->isAdmin() && $authUser->company)
        <section class="bg-white shadow rounded-lg p-6">
            <header class="mb-4">
                <h3 class="text-lg font-semibold text-gray-900">
                    Invite a teammate to {{ $authUser->company->name }}
                </h3>
                <p class="text-sm text-gray-500">
                    They'll receive an email with a link to set up their account.
                </p>
            </header>

            <form wire:submit="invite" class="grid gap-4 sm:grid-cols-3">
                <div class="sm:col-span-2">
                    <x-label for="email" value="Email address" />
                    <x-input id="email" type="email" class="mt-1 block w-full"
                             wire:model="email" placeholder="teammate@example.com" />
                    <x-input-error for="email" class="mt-2" />
                </div>

                <div>
                    <x-label for="role" value="Role" />
                    <select id="role" wire:model="role"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        @foreach ($assignableRoles as $assignable)
                            <option value="{{ $assignable->value }}">{{ $assignable->label() }}</option>
                        @endforeach
                    </select>
                    <x-input-error for="role" class="mt-2" />
                </div>

                <div class="sm:col-span-3 flex items-center justify-end gap-3">
                    <span wire:loading wire:target="invite" class="text-sm text-gray-500">
                        Sending&hellip;
                    </span>
                    <x-button type="submit">
                        Send invitation
                    </x-button>
                </div>
            </form>
        </section>
    @endif

    {{-- Member fallback --}}
    @if ($authUser?->isMember())
        <section class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900">
                {{ $authUser->company?->name ?? 'Your account' }}
            </h3>
            <p class="mt-1 text-sm text-gray-500">
                You're a Member of this company. Ask an Admin to invite more teammates.
            </p>
        </section>
    @endif

    {{-- Pending invitations --}}
    @if ($authUser?->isAdmin())
        <section class="bg-white shadow rounded-lg overflow-hidden">
            <header class="px-6 py-4 border-b border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900">Pending invitations</h3>
                <p class="text-sm text-gray-500">
                    @if ($authUser->isSuperAdmin())
                        Pending invitations across all companies.
                    @else
                        Pending invitations for {{ $authUser->company?->name }}.
                    @endif
                </p>
            </header>

            @if ($this->pendingInvitations->isEmpty())
                <div class="px-6 py-8 text-sm text-gray-500 text-center">
                    No pending invitations.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <th class="px-6 py-3">Email</th>
                                <th class="px-6 py-3">Role</th>
                                @if ($authUser->isSuperAdmin())
                                    <th class="px-6 py-3">Company</th>
                                @endif
                                <th class="px-6 py-3">Invited by</th>
                                <th class="px-6 py-3">Expires</th>
                                <th class="px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($this->pendingInvitations as $invitation)
                                <tr wire:key="invitation-{{ $invitation->id }}">
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $invitation->email }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        <span @class([
                                            'inline-flex items-center px-2 py-0.5 rounded text-xs font-medium',
                                            'bg-indigo-100 text-indigo-800' => $invitation->role->value === 'admin',
                                            'bg-gray-100 text-gray-800' => $invitation->role->value === 'member',
                                        ])>
                                            {{ $invitation->role->label() }}
                                        </span>
                                    </td>
                                    @if ($authUser->isSuperAdmin())
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $invitation->company->name }}</td>
                                    @endif
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ $invitation->invitedBy->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">
                                        {{ $invitation->expires_at->diffForHumans() }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-right space-x-3">
                                        <button type="button"
                                                class="text-indigo-600 hover:text-indigo-900"
                                                onclick="navigator.clipboard.writeText('{{ route('invitations.show', $invitation->token) }}'); this.innerText='Copied!'; setTimeout(()=>this.innerText='Copy link', 1500);">
                                            Copy link
                                        </button>
                                        <button type="button"
                                                wire:click="revoke({{ $invitation->id }})"
                                                wire:confirm="Revoke invitation for {{ $invitation->email }}?"
                                                class="text-red-600 hover:text-red-900">
                                            Revoke
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endif
</div>
