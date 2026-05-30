<div class="space-y-6">
    @if (session('short_urls_status'))
        <div class="rounded-md bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
            {{ session('short_urls_status') }}
        </div>
    @endif

    {{-- Create form: Admin and Member only --}}
    @if ($canCreate)
        <section class="bg-white shadow rounded-lg p-6">
            <header class="mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Create a short URL</h3>
                <p class="text-sm text-gray-500">Paste a long URL and we'll generate a short link.</p>
            </header>

            <form wire:submit="createShortUrl" class="flex flex-col sm:flex-row sm:items-start gap-3">
                <div class="flex-1">
                    <x-label for="originalUrl" value="Destination URL" class="sr-only" />
                    <x-input id="originalUrl" type="url" class="block w-full"
                             wire:model="originalUrl"
                             placeholder="https://example.com/very/long/path?with=params" />
                    <x-input-error for="originalUrl" class="mt-2" />
                </div>

                <div class="flex items-center gap-3">
                    <span wire:loading wire:target="createShortUrl" class="text-sm text-gray-500">
                        Shortening&hellip;
                    </span>
                    <x-button type="submit">Shorten</x-button>
                </div>
            </form>
        </section>
    @elseif ($authUser?->isSuperAdmin())
        <section class="bg-white shadow rounded-lg p-6">
            <p class="text-sm text-gray-600">
                As a Super Admin you can view every company's short URLs, but creating new ones is reserved for
                Admins and Members.
            </p>
        </section>
    @endif

    {{-- Listing --}}
    <section class="bg-white shadow rounded-lg overflow-hidden">
        <header class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Short URLs</h3>
                <p class="text-sm text-gray-500">
                    @if ($authUser?->isSuperAdmin())
                        Showing short URLs across every company.
                    @elseif ($authUser?->isAdmin())
                        Showing short URLs for {{ $authUser->company?->name }}.
                    @else
                        Showing short URLs you created.
                    @endif
                </p>
            </div>
        </header>

        @if ($shortUrls->isEmpty())
            <div class="px-6 py-10 text-sm text-gray-500 text-center">
                No short URLs to show yet.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <th class="px-6 py-3">Short link</th>
                            <th class="px-6 py-3">Destination</th>
                            <th class="px-6 py-3 text-center">Clicks</th>
                            @if ($authUser?->isAdmin() || $authUser?->isSuperAdmin())
                                <th class="px-6 py-3">Created by</th>
                            @endif
                            @if ($authUser?->isSuperAdmin())
                                <th class="px-6 py-3">Company</th>
                            @endif
                            <th class="px-6 py-3">Created</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @foreach ($shortUrls as $link)
                            @php($shortLink = url('/s/'.$link->code))
                            <tr wire:key="short-url-{{ $link->id }}">
                                <td class="px-6 py-4 text-sm">
                                    <a href="{{ $shortLink }}" target="_blank" rel="noopener"
                                       class="font-mono text-indigo-600 hover:text-indigo-800">
                                        {{ $shortLink }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700 max-w-xs">
                                    <div class="truncate" title="{{ $link->original_url }}">
                                        {{ $link->original_url }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-center text-gray-700">{{ $link->clicks }}</td>
                                @if ($authUser?->isAdmin() || $authUser?->isSuperAdmin())
                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $link->user?->name ?? '—' }}
                                    </td>
                                @endif
                                @if ($authUser?->isSuperAdmin())
                                    <td class="px-6 py-4 text-sm text-gray-700">{{ $link->company->name }}</td>
                                @endif
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $link->created_at->diffForHumans() }}
                                </td>
                                <td class="px-6 py-4 text-sm text-right space-x-3">
                                    <button type="button"
                                            class="text-indigo-600 hover:text-indigo-900"
                                            onclick="navigator.clipboard.writeText('{{ $shortLink }}'); this.innerText='Copied!'; setTimeout(()=>this.innerText='Copy', 1500);">
                                        Copy
                                    </button>
                                    @can('delete', $link)
                                        <button type="button"
                                                wire:click="delete({{ $link->id }})"
                                                wire:confirm="Delete this short URL?"
                                                class="text-red-600 hover:text-red-900">
                                            Delete
                                        </button>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-3 border-t border-gray-100">
                {{ $shortUrls->links() }}
            </div>
        @endif
    </section>
</div>
