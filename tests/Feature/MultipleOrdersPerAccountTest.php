<?php

namespace Tests\Feature;

use App\Models\Account;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MultipleOrdersPerAccountTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('account', function (Blueprint $table): void {
            $table->increments('account_id');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('USER');
            $table->string('phone_number')->nullable();
            $table->string('account_status')->default('ACTIVE');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('address', function (Blueprint $table): void {
            $table->increments('address_id');
            $table->unsignedInteger('account_id');
            $table->string('recipient_name');
            $table->string('phone_number');
            $table->string('street');
            $table->string('city');
            $table->string('region')->nullable();
            $table->string('barangay')->nullable();
            $table->string('province');
            $table->string('postal_code');
            $table->boolean('is_default')->default(false);
        });

        Schema::create('product', function (Blueprint $table): void {
            $table->increments('product_id');
            $table->string('product_name');
            $table->string('image')->nullable();
        });

        Schema::create('product_variant', function (Blueprint $table): void {
            $table->increments('variant_id');
            $table->unsignedInteger('product_id');
            $table->string('size');
            $table->string('sku');
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('stock_quantity')->default(0);
        });

        Schema::create('cart', function (Blueprint $table): void {
            $table->increments('cart_id');
            $table->unsignedInteger('account_id');
            $table->timestamps();
        });

        Schema::create('cart_item', function (Blueprint $table): void {
            $table->increments('cart_item_id');
            $table->unsignedInteger('cart_id');
            $table->unsignedInteger('variant_id');
            $table->unsignedInteger('quantity')->default(1);
            $table->timestamp('added_at')->nullable();
        });

        Schema::create('order', function (Blueprint $table): void {
            $table->increments('order_id');
            $table->unsignedInteger('customer_id')->index('fk_order_customer');
            $table->unsignedInteger('processed_by')->nullable();
            $table->unsignedInteger('address_id');
            $table->decimal('total_amount', 10, 2);
            $table->decimal('shipping_fee', 10, 2)->default(0);
            $table->string('order_status')->default('PENDING');
            $table->timestamp('order_date')->nullable();
            $table->timestamp('updated_at')->nullable();
        });

        Schema::create('order_item', function (Blueprint $table): void {
            $table->increments('order_item_id');
            $table->unsignedInteger('order_id');
            $table->unsignedInteger('variant_id');
            $table->unsignedInteger('quantity');
            $table->decimal('price', 10, 2);
            $table->decimal('subtotal', 10, 2);
        });

        Schema::create('payment', function (Blueprint $table): void {
            $table->increments('payment_id');
            $table->unsignedInteger('order_id');
            $table->string('payment_method');
            $table->decimal('amount', 10, 2);
            $table->string('payment_status');
            $table->timestamp('payment_date')->nullable();
            $table->string('transaction_reference')->nullable();
            $table->string('proof_image')->nullable();
        });

        Schema::create('shipment', function (Blueprint $table): void {
            $table->increments('shipment_id');
            $table->unsignedInteger('order_id');
            $table->text('shipping_address');
            $table->string('shipment_status');
            $table->string('tracking_number')->nullable();
            $table->string('courier')->nullable();
            $table->timestamp('shipped_date')->nullable();
            $table->timestamp('delivered_date')->nullable();
        });

        Schema::create('notification', function (Blueprint $table): void {
            $table->increments('notification_id');
            $table->unsignedInteger('sender_account_id')->nullable();
            $table->unsignedInteger('receiver_account_id');
            $table->text('message');
            $table->string('notification_type');
            $table->string('status');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function test_account_can_place_a_second_order_after_a_previous_order_was_cancelled(): void
    {
        $account = Account::query()->create([
            'name' => 'Survey Participant',
            'email' => 'participant@example.test',
            'password' => 'password',
        ]);
        $addressId = DB::table('address')->insertGetId([
            'account_id' => $account->account_id,
            'recipient_name' => $account->name,
            'phone_number' => '09123456789',
            'street' => 'Test Street',
            'city' => 'Test City',
            'region' => 'Test Region',
            'barangay' => 'Test Barangay',
            'province' => 'Test Province',
            'postal_code' => '1000',
        ]);
        $productId = DB::table('product')->insertGetId(['product_name' => 'Survey Product']);
        $variantId = DB::table('product_variant')->insertGetId([
            'product_id' => $productId,
            'size' => 'M',
            'sku' => 'SURVEY-M',
            'price' => 100,
            'stock_quantity' => 5,
        ]);
        $cartId = DB::table('cart')->insertGetId([
            'account_id' => $account->account_id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('cart_item')->insert([
            'cart_id' => $cartId,
            'variant_id' => $variantId,
            'quantity' => 1,
        ]);

        $payload = [
            'address_id' => $addressId,
            'payment_method' => 'COD',
        ];

        $this->actingAs($account)
            ->post(route('checkout.store'), $payload)
            ->assertRedirect();

        DB::table('order')->update(['order_status' => 'CANCELLED']);
        DB::table('cart_item')->insert([
            'cart_id' => $cartId,
            'variant_id' => $variantId,
            'quantity' => 1,
        ]);

        $this->actingAs($account)
            ->post(route('checkout.store'), $payload)
            ->assertRedirect(route('orders.confirmation', 2));

        $this->assertSame(2, DB::table('order')->count());
        $this->assertSame(3, (int) DB::table('product_variant')->value('stock_quantity'));

        $admin = Account::query()->create([
            'name' => 'Store Administrator',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'ADMIN',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('#1')
            ->assertSee('#2');
    }

    public function test_admin_dashboard_summarizes_order_payment_and_student_activity(): void
    {
        $admin = Account::query()->create([
            'name' => 'Store Administrator',
            'email' => 'admin@example.test',
            'password' => 'password',
            'role' => 'ADMIN',
        ]);
        $customer = Account::query()->create([
            'name' => 'School Tester',
            'email' => 'tester@example.test',
            'password' => 'password',
        ]);
        $productId = DB::table('product')->insertGetId([
            'product_name' => 'Test Jersey',
        ]);
        $variantId = DB::table('product_variant')->insertGetId([
            'product_id' => $productId,
            'size' => 'M',
            'sku' => 'TEST-M',
            'price' => 125,
            'stock_quantity' => 5,
        ]);
        $orderId = DB::table('order')->insertGetId([
            'customer_id' => $customer->account_id,
            'address_id' => 1,
            'total_amount' => 125,
            'order_status' => 'PENDING',
            'order_date' => now(),
            'updated_at' => now(),
        ]);
        DB::table('order_item')->insert([
            'order_id' => $orderId,
            'variant_id' => $variantId,
            'quantity' => 1,
            'price' => 125,
            'subtotal' => 125,
        ]);
        DB::table('payment')->insert([
            'order_id' => $orderId,
            'payment_method' => 'GCASH',
            'amount' => 125,
            'payment_status' => 'PENDING',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('School Testing Overview')
            ->assertSee('ORDER WORKFLOW')
            ->assertSee('PAYMENT REVIEW')
            ->assertSee('1 GCash receipt(s) awaiting review.')
            ->assertSee('School Tester')
            ->assertSee('RECENT REGISTRATIONS');
    }
}
