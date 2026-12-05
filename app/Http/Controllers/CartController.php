<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variant,variant_id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $variant = ProductVariant::with('product')->findOrFail($validated['variant_id']);

        if ($variant->stock_quantity <= 0) {
            return back()->withErrors(['cart' => 'This size is currently out of stock.']);
        }

        $requestedQty = min((int) $validated['quantity'], $variant->stock_quantity);

        if ($request->user()) {
            $cart = Cart::firstOrCreate(['account_id' => $request->user()->account_id]);

            $item = CartItem::where('cart_id', $cart->cart_id)
                ->where('variant_id', $variant->variant_id)
                ->first();

            if ($item) {
                $item->quantity = min($item->quantity + $requestedQty, $variant->stock_quantity);
                $item->save();
            } else {
                CartItem::create([
                    'cart_id' => $cart->cart_id,
                    'variant_id' => $variant->variant_id,
                    'quantity' => $requestedQty,
                ]);
            }
        } else {
            $guestCart = session()->get('guest_cart', []);
            $vid = $variant->variant_id;
            $existingQty = $guestCart[$vid]['quantity'] ?? 0;
            $guestCart[$vid] = [
                'variant_id' => $vid,
                'quantity' => min($existingQty + $requestedQty, $variant->stock_quantity),
            ];
            session()->put('guest_cart', $guestCart);
        }

        return back()->with('open_cart', true);
    }

    public function update(Request $request, int $variantId): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:increment,decrement'],
        ]);

        $variant = ProductVariant::findOrFail($variantId);

        if ($request->user()) {
            $cart = Cart::where('account_id', $request->user()->account_id)->first();
            $item = $cart ? CartItem::where('cart_id', $cart->cart_id)->where('variant_id', $variantId)->first() : null;

            if ($item) {
                if ($validated['action'] === 'increment') {
                    $item->quantity = min($item->quantity + 1, $variant->stock_quantity);
                    $item->save();
                } elseif ($item->quantity > 1) {
                    $item->decrement('quantity');
                } else {
                    $item->delete();
                }
            }
        } else {
            $guestCart = session()->get('guest_cart', []);
            if (isset($guestCart[$variantId])) {
                if ($validated['action'] === 'increment') {
                    $guestCart[$variantId]['quantity'] = min($guestCart[$variantId]['quantity'] + 1, $variant->stock_quantity);
                } elseif ($guestCart[$variantId]['quantity'] > 1) {
                    $guestCart[$variantId]['quantity']--;
                } else {
                    unset($guestCart[$variantId]);
                }
                session()->put('guest_cart', $guestCart);
            }
        }

        return back()->with('open_cart', true);
    }

    public function remove(Request $request, int $variantId): RedirectResponse
    {
        if ($request->user()) {
            $cart = Cart::where('account_id', $request->user()->account_id)->first();
            if ($cart) {
                CartItem::where('cart_id', $cart->cart_id)->where('variant_id', $variantId)->delete();
            }
        } else {
            $guestCart = session()->get('guest_cart', []);
            unset($guestCart[$variantId]);
            session()->put('guest_cart', $guestCart);
        }

        return back()->with('open_cart', true);
    }
}