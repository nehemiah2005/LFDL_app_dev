<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $items = collect();

            if (Auth::check()) {
                $cart = Cart::with('items.variant.product')
                    ->where('account_id', Auth::id())
                    ->first();

                if ($cart) {
                    $items = $cart->items->map(function ($item) {
                        $price = (float) ($item->variant->price ?? 0);
                        return (object) [
                            'variant_id' => $item->variant_id,
                            'product_name' => $item->variant->product->product_name ?? 'Product',
                            'size' => $item->variant->size ?? '',
                            'image' => $item->variant->product->image
                                ? Storage::disk(config('filesystems.uploads'))->url($item->variant->product->image)
                                : null,
                            'price' => $price,
                            'quantity' => $item->quantity,
                            'total' => $price * $item->quantity,
                        ];
                    });
                }
            } else {
                $guestCart = session('guest_cart', []);
                if (! empty($guestCart)) {
                    $variants = ProductVariant::with('product')
                        ->whereIn('variant_id', array_keys($guestCart))
                        ->get()
                        ->keyBy('variant_id');

                    $items = collect($guestCart)->map(function ($entry) use ($variants) {
                        $variant = $variants->get($entry['variant_id']);
                        if (! $variant) {
                            return null;
                        }
                        $price = (float) $variant->price;
                        return (object) [
                            'variant_id' => $variant->variant_id,
                            'product_name' => $variant->product->product_name ?? 'Product',
                            'size' => $variant->size,
                            'image' => $variant->product->image
                                ? Storage::disk(config('filesystems.uploads'))->url($variant->product->image)
                                : null,
                            'price' => $price,
                            'quantity' => $entry['quantity'],
                            'total' => $price * $entry['quantity'],
                        ];
                    })->filter()->values();
                }
            }

            $view->with([
                'drawerCartItems' => $items,
                'drawerCartCount' => $items->sum('quantity'),
                'drawerCartSubtotal' => $items->sum('total'),
            ]);
        });
    }
}