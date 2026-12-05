<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function shop(Request $request): View
    {
        $activeFilter = strtoupper((string) $request->query('category', 'ALL'));

        $categories = Category::orderBy('category_id')->get();

        $products = Product::with(['variants', 'category'])
            ->where('status', 'AVAILABLE')
            ->when($activeFilter === 'NEW', function ($query) {
                $query->latest('created_at')->take(8);
            })
            ->when(! in_array($activeFilter, ['ALL', 'NEW'], true), function ($query) use ($activeFilter) {
                $query->whereHas('category', function ($q) use ($activeFilter) {
                    $q->whereRaw('UPPER(category_name) = ?', [$activeFilter]);
                });
            })
            ->latest('created_at')
            ->get();

        return view('storefront.shop', [
            'categories' => $categories,
            'products' => $products,
            'activeFilter' => $activeFilter,
        ]);
    }

    public function show(Product $product): View
    {
    $product->load(['variants', 'category']);

    $relatedProducts = Product::with('variants')
        ->where('status', 'AVAILABLE')
        ->where('product_id', '!=', $product->product_id)
        ->inRandomOrder()
        ->take(4)
        ->get();

    return view('storefront.product-show', [
        'product' => $product,
        'relatedProducts' => $relatedProducts,
    ]);
    }

    // Contact methods
    public function contact(): View
    {
    return view('storefront.contact');
    }

    public function submitContact(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'message' => ['required', 'string', 'max:2000'],
        ]);
        ContactMessage::create([...$validated, 'is_read' => false]);

    return back()->with('contact_sent', 'Message received. Ride safe—we will get back to you shortly.');
    }

    // Community methods
    public function community(): View
    {
    $posts = \App\Models\CommunityPost::withCount('comments')
        ->latest('created_at')
        ->get();

    return view('storefront.community', ['posts' => $posts]);
    }

    public function storeCommunityPost(Request $request): \Illuminate\Http\RedirectResponse
    {
    abort_unless($request->user()?->isAdmin(), 403);

    $validated = $request->validate([
        'image' => ['required', 'image', 'max:4096'],
        'caption' => ['required', 'string', 'max:2000'],
    ]);

    $path = $request->file('image')->store('community', config('filesystems.uploads'));

    \App\Models\CommunityPost::create([
        'account_id' => $request->user()->account_id,
        'image' => $path,
        'caption' => $validated['caption'],
    ]);

    return redirect()->route('community');
    }

    public function likeCommunityPost(\App\Models\CommunityPost $post): \Illuminate\Http\RedirectResponse
    {
    $post->increment('likes_count');
    return back();
    }

    public function communityComments(\App\Models\CommunityPost $post): View
    {
    $post->load('comments.author');
    return view('storefront.community-comments', ['post' => $post]);
    }

    public function storeCommunityComment(Request $request, \App\Models\CommunityPost $post): \Illuminate\Http\RedirectResponse
    {
    $validated = $request->validate([
        'body' => ['required', 'string', 'max:1000'],
    ]);

    \App\Models\CommunityComment::create([
        'post_id' => $post->post_id,
        'account_id' => $request->user()->account_id,
        'body' => $validated['body'],
    ]);

    return back();
    }

    //Lookbook methods

    public function lookbook(): View
    {
    $photos = \App\Models\Lookbook::latest('created_at')->get();

    return view('storefront.lookbook', ['photos' => $photos]);
    }

    public function storeLookbook(\Illuminate\Http\Request $request): \Illuminate\Http\RedirectResponse
    {
    abort_unless($request->user()?->isAdmin(), 403);

    $request->validate([
        'image' => ['required', 'image', 'max:5120'],
    ]);

    $path = $request->file('image')->store('lookbook', config('filesystems.uploads'));

    \App\Models\Lookbook::create([
        'account_id' => $request->user()->account_id,
        'image' => $path,
    ]);

    return redirect()->route('lookbook');
    }

    public function destroyLookbook(\Illuminate\Http\Request $request, \App\Models\Lookbook $lookbook): \Illuminate\Http\RedirectResponse
    {
    abort_unless($request->user()?->isAdmin(), 403);

    Storage::disk(config('filesystems.uploads'))->delete($lookbook->image);
    $lookbook->delete();

    return redirect()->route('lookbook');
    }
}

