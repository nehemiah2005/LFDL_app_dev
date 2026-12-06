<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Address;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AccountDeletionTest extends TestCase
{
    public function test_account_settings_show_the_delete_account_option(): void
    {
        $this->createDeletionSchema();
        $account = $this->createAccount('customer@example.com');

        $this->actingAs($account)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('PROFILE')
            ->assertSee('lg:grid-cols-2', false)
            ->assertSee('bg-lfdl-surface', false)
            ->assertSee('Delete account')
            ->assertSee('order history');
    }

    public function test_deleting_an_account_also_deletes_its_orders_and_order_items(): void
    {
        $this->createDeletionSchema();
        $account = $this->createAccount('customer@example.com');
        $address = Address::create([
            'account_id' => $account->account_id,
            'recipient_name' => $account->name,
            'phone_number' => '0912345678',
            'street' => '42 Cycle Lane',
            'city' => 'Manila',
            'region' => 'Metro Manila',
            'barangay' => 'Ermita',
            'province' => 'Metro Manila',
            'postal_code' => '',
            'is_default' => true,
        ]);
        $orderId = DB::table('order')->insertGetId([
            'customer_id' => $account->account_id,
            'address_id' => $address->address_id,
        ], 'order_id');
        $orderItemId = DB::table('order_item')->insertGetId([
            'order_id' => $orderId,
        ], 'order_item_id');

        $response = $this->actingAs($account)
            ->delete(route('profile.destroy'), ['password' => 'password']);

        $response->assertRedirect('/');
        $this->assertGuest();
        $this->assertDatabaseMissing('account', ['account_id' => $account->account_id]);
        $this->assertDatabaseMissing('order', ['order_id' => $orderId]);
        $this->assertDatabaseMissing('order_item', ['order_item_id' => $orderItemId]);
        $this->assertDatabaseMissing('address', ['address_id' => $address->address_id]);
    }

    public function test_account_deletion_requires_the_current_password(): void
    {
        $this->createDeletionSchema();
        $account = $this->createAccount('customer@example.com');

        $this->actingAs($account)
            ->from(route('profile.edit'))
            ->delete(route('profile.destroy'), ['password' => 'incorrect'])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrorsIn('userDeletion', 'password');

        $this->assertDatabaseHas('account', ['account_id' => $account->account_id]);
    }

    public function test_account_with_created_products_cannot_be_deleted(): void
    {
        $this->createDeletionSchema();
        $account = $this->createAccount('admin@example.com', 'ADMIN');
        $this->createAccount('other-admin@example.com', 'ADMIN');
        DB::table('product')->insert([
            'created_by' => $account->account_id,
        ]);

        $this->actingAs($account)
            ->from(route('profile.edit'))
            ->delete(route('profile.destroy'), ['password' => 'password'])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrorsIn('userDeletion', 'account');

        $this->assertDatabaseHas('account', ['account_id' => $account->account_id]);
    }

    public function test_last_active_administrator_cannot_delete_their_account(): void
    {
        $this->createDeletionSchema();
        $account = $this->createAccount('admin@example.com', 'ADMIN');

        $this->actingAs($account)
            ->from(route('profile.edit'))
            ->delete(route('profile.destroy'), ['password' => 'password'])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrorsIn('userDeletion', 'account');

        $this->assertDatabaseHas('account', ['account_id' => $account->account_id]);
    }

    public function test_account_cannot_be_deleted_if_another_customers_order_uses_its_address(): void
    {
        $this->createDeletionSchema();
        $account = $this->createAccount('address-owner@example.com');
        $customer = $this->createAccount('customer@example.com');
        $address = Address::create([
            'account_id' => $account->account_id,
            'recipient_name' => $account->name,
            'phone_number' => '0912345678',
            'street' => '42 Cycle Lane',
            'city' => 'Manila',
            'region' => 'Metro Manila',
            'barangay' => 'Ermita',
            'province' => 'Metro Manila',
            'postal_code' => '',
            'is_default' => true,
        ]);
        $orderId = DB::table('order')->insertGetId([
            'customer_id' => $customer->account_id,
            'address_id' => $address->address_id,
        ], 'order_id');

        $this->actingAs($account)
            ->from(route('profile.edit'))
            ->delete(route('profile.destroy'), ['password' => 'password'])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrorsIn('userDeletion', 'account');

        $this->assertDatabaseHas('account', ['account_id' => $account->account_id]);
        $this->assertDatabaseHas('order', ['order_id' => $orderId]);
    }

    private function createDeletionSchema(): void
    {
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
            $table->foreign('account_id')->references('account_id')->on('account')->cascadeOnDelete();
        });

        Schema::create('cart', function (Blueprint $table): void {
            $table->increments('cart_id');
            $table->unsignedInteger('account_id');
            $table->foreign('account_id')->references('account_id')->on('account')->cascadeOnDelete();
        });

        Schema::create('order', function (Blueprint $table): void {
            $table->increments('order_id');
            $table->unsignedInteger('customer_id');
            $table->unsignedInteger('address_id');
            $table->foreign('customer_id')->references('account_id')->on('account');
            $table->foreign('address_id')->references('address_id')->on('address');
        });

        Schema::create('order_item', function (Blueprint $table): void {
            $table->increments('order_item_id');
            $table->unsignedInteger('order_id');
            $table->foreign('order_id')->references('order_id')->on('order')->cascadeOnDelete();
        });

        Schema::create('product', function (Blueprint $table): void {
            $table->increments('product_id');
            $table->unsignedInteger('created_by');
            $table->foreign('created_by')->references('account_id')->on('account');
        });
    }

    private function createAccount(string $email, string $role = 'USER'): Account
    {
        return Account::create([
            'name' => 'Test Account',
            'email' => $email,
            'password' => 'password',
            'role' => $role,
            'phone_number' => '0912345678',
            'account_status' => 'ACTIVE',
        ]);
    }
}
