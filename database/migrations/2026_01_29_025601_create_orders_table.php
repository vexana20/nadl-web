<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete(); // guest = null

            $table->string('code')->unique();

            $table->string('email');
            $table->string('name');
            $table->string('phone');

            $table->string('address_line');
            $table->string('city');
            $table->string('province');
            $table->string('postal_code');

            $table->string('payment_method')->default('manual'); // manual / cod
            $table->string('status')->default('pending'); // pending, paid, shipped, done

            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('shipping_cost')->default(0);
            $table->unsignedInteger('grand_total');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
