<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('expires_at')->nullable()->after('status');
        });

        // Set expires_at for existing pending orders (1 hour from creation)
        \DB::table('orders')
            ->where('status', 'pending')
            ->whereNull('expires_at')
            ->update(['expires_at' => \DB::raw('DATE_ADD(created_at, INTERVAL 1 HOUR)')]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('expires_at');
        });
    }
};
