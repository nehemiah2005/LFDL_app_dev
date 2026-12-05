<?php

namespace Tests\Feature;

use App\Mail\OrderStatusUpdated;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminStoreOperationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_access_store_operations(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_add_update_and_remove_a_product(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'LFDL Cap',
            'price' => 45,
            'stock' => 25,
            'category' => 'Accessories',
        ])->assertRedirect();

        $product = Product::query()->where('name', 'LFDL Cap')->firstOrFail();
        $this->assertSame(25, $product->stock);
        $this->assertTrue($product->is_available);

        $this->actingAs($admin)->patch(route('admin.products.update', $product), [
            'stock' => 0,
        ])->assertRedirect();

        $this->assertDatabaseHas('products', ['id' => $product->id, 'stock' => 0, 'is_available' => false]);

        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))->assertRedirect();
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_admin_can_add_a_product_with_a_local_image(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'LFDL Hoodie',
            'price' => 85,
            'stock' => 10,
            'category' => 'Sweatshirts / Hoodies',
            'image' => UploadedFile::fake()->create('lfdl-hoodie.jpg', 100, 'image/jpeg'),
        ])->assertRedirect();

        $product = Product::query()->where('name', 'LFDL Hoodie')->firstOrFail();

        $this->assertTrue(Storage::disk('public')->exists('products/'.basename($product->image_url)));
        $this->assertStringStartsWith('/storage/products/', $product->image_url);
    }

    public function test_admin_status_update_sends_customer_notification(): void
    {
        Mail::fake();
        $admin = $this->admin();
        $customer = User::factory()->create(['email_verified_at' => now()]);
        $order = Order::query()->create([
            'user_id' => $customer->id,
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'shipping_address' => '42 Cycle Lane',
            'total' => 100,
            'status' => 'pending',
        ]);
        OrderItem::query()->create([
            'order_id' => $order->id,
            'product_name' => 'Test Jersey',
            'unit_price' => 100,
            'quantity' => 1,
            'subtotal' => 100,
        ]);

        $this->actingAs($admin)->patch(route('admin.orders.update', $order), [
            'status' => 'shipped',
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'shipped']);
        Mail::assertSent(OrderStatusUpdated::class, fn (OrderStatusUpdated $mail): bool =>
            $mail->order->id === $order->id && $mail->order->status === 'shipped'
        );
    }

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
    }
}