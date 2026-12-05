<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontCartTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_add_a_product_to_the_cart(): void
    {
        $product = $this->product();

        $response = $this->post(route('cart.add', $product));

        $response->assertRedirect();
        $response->assertSessionHas('cart.'. $product->id, 1);
    }

    public function test_verified_user_can_place_an_order_from_the_cart(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $product = $this->product();

        $this->actingAs($user)->post(route('cart.add', $product));

        $response = $this->actingAs($user)->post(route('checkout.place'), [
            'name' => $user->name,
            'email' => $user->email,
            'address' => '42 Cycle Lane',
        ]);

        $response->assertOk()->assertViewIs('storefront.order-confirmation');
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'status' => 'pending',
            'total' => $product->price,
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
        $response->assertSessionMissing('cart');
    }

    public function test_shop_can_filter_products_by_release_section(): void
    {
        $shirt = $this->product(['name' => 'Section Shirt', 'category' => 'T-Shirts']);
        $accessory = $this->product(['name' => 'Section Accessory', 'category' => 'Accessories']);

        $response = $this->get(route('shop', ['section' => 't-shirts']));

        $response->assertOk()
            ->assertSee('Section Shirt')
            ->assertDontSee('Section Accessory');

        $allResponse = $this->get(route('shop'));

        $allResponse->assertSee('Section Shirt')->assertSee('Section Accessory');
        $this->assertTrue($shirt->is_available);
    }

    public function test_shop_latest_section_only_shows_featured_available_products(): void
    {
        $this->product(['name' => 'Latest Release', 'is_featured' => true]);
        $this->product(['name' => 'Older Release', 'is_featured' => false]);
        $this->product(['name' => 'Unavailable Release', 'is_featured' => true, 'is_available' => false]);

        $response = $this->get(route('shop', ['section' => 'latest']));

        $response->assertOk()
            ->assertSee('Latest Release')
            ->assertDontSee('Older Release')
            ->assertDontSee('Unavailable Release');
    }

    private function product(array $overrides = []): Product
    {
        return Product::query()->create(array_merge([
            'name' => 'Test Jersey',
            'slug' => 'test-jersey-'.uniqid(),
            'description' => 'Test cycling jersey',
            'price' => 100,
            'category' => 'Cycling jerseys',
            'is_featured' => true,
            'is_available' => true,
            'sort_order' => 1,
        ], $overrides));
    }
}
