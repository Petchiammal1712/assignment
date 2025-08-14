<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUrlRequest;
use App\Models\Url;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UrlController extends Controller
{
    // Home page: form + recent links
    public function index()
    {
        $recent = Url::latest()->limit(10)->get();
        return view('shortener', compact('recent'));
    }

    // Create short link
    public function store(StoreUrlRequest $request)
    {
        $original = trim($request->input('original_url'));
        $custom   = $request->input('custom_alias');

        // If alias chosen, ensure it's unique
        if ($custom) {
            if (Url::where('short_code', $custom)->exists()) {
                return back()->withErrors(['custom_alias' => 'This alias is already taken.'])->withInput();
            }
            $shortCode = $custom;
        } else {
            // Generate unique short code
            $shortCode = $this->generateUniqueCode();
        }

        $url = Url::create([
            'original_url' => $original,
            'short_code'   => $shortCode,
        ]);

        return redirect()->route('preview', ['code' => $url->short_code])->with('created', true);
    }

    // Preview page (after creation or when visiting /<code>?)
    public function preview(string $code)
    {
        $url = Url::where('short_code', $code)->firstOrFail();
        return view('preview', compact('url'));
    }

    // Redirect short code -> original URL
   public function go(Request $request, string $code): RedirectResponse
{
    $url = Url::where('short_code', $code)->firstOrFail();

    // increment analytics
    $url->increment('clicks');
    $url->last_accessed_at = now();
    $url->save();

    // redirect to the original link
    return redirect()->away($url->original_url);
}


    // Simple unique generator (Base62)
    private function generateUniqueCode(int $length = 7): string
    {
        do {
            // Base62 random
            $code = $this->base62Random($length);
        } while (Url::where('short_code', $code)->exists());

        return $code;
    }

    private function base62Random(int $length): string
    {
        $alphabet = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $out = '';
        for ($i = 0; $i < $length; $i++) {
            $out .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }
        return $out;
    }

    
}
