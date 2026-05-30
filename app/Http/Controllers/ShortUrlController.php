<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\RedirectResponse;

class ShortUrlController extends Controller
{
    /**
     * Publicly resolve a short URL code and redirect to its destination.
     */
    public function resolve(string $code): RedirectResponse
    {
        $shortUrl = ShortUrl::where('code', $code)->first();

        if (! $shortUrl) {
            abort(404);
        }

        $shortUrl->recordClick();

        return redirect()->away($shortUrl->original_url, 302);
    }
}
