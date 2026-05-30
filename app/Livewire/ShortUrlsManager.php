<?php

namespace App\Livewire;

use App\Models\ShortUrl;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;
use Livewire\WithPagination;

class ShortUrlsManager extends Component
{
    use WithPagination;

    public string $originalUrl = '';

    public function createShortUrl(): void
    {
        Gate::authorize('create', ShortUrl::class);

        $data = $this->validate([
            'originalUrl' => ['required', 'url:http,https', 'max:2048'],
        ]);

        $user = Auth::user();

        ShortUrl::create([
            'user_id' => $user->id,
            'company_id' => $user->company_id,
            'code' => ShortUrl::generateUniqueCode(),
            'original_url' => $data['originalUrl'],
        ]);

        $this->reset('originalUrl');
        $this->resetPage();

        session()->flash('short_urls_status', 'Short URL created.');
    }

    public function delete(int $id): void
    {
        $shortUrl = ShortUrl::findOrFail($id);

        Gate::authorize('delete', $shortUrl);

        $shortUrl->delete();

        session()->flash('short_urls_status', 'Short URL deleted.');
    }

    public function render(): View
    {
        $user = Auth::user();

        $shortUrls = ShortUrl::query()
            ->with(['user', 'company'])
            ->visibleTo($user)
            ->latest()
            ->paginate(10);

        return view('livewire.short-urls-manager', [
            'authUser' => $user,
            'canCreate' => Gate::allows('create', ShortUrl::class),
            'shortUrls' => $shortUrls,
        ]);
    }
}
