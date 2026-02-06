<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('text'); // text, image, json, boolean
            $table->string('group')->default('general'); // general, hero, store
            $table->timestamps();
        });

        // Insert default hero slides
        \DB::table('settings')->insert([
            [
                'key' => 'hero_slides',
                'value' => json_encode([
                    ['image' => '/images/hero/hero-main.jpg', 'title' => 'OWN THE SCENE', 'subtitle' => 'New Collection 2026'],
                ]),
                'type' => 'json',
                'group' => 'hero',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
