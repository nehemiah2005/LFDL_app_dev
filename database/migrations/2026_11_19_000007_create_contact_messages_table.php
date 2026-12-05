<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('contact_message')) {
            Schema::create('contact_message', function (Blueprint $table) {
                $table->increments('message_id');
                $table->string('name', 150);
                $table->string('email', 150);
                $table->string('phone', 30)->nullable();
                $table->text('message');
                $table->boolean('is_read')->default(false);
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_message');
    }
};
