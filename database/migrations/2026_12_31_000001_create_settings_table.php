<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 100)->primary();
            $table->json('value')->nullable();
            // System settings belong to the service provider and never reach the admin panel.
            $table->boolean('is_system')->default(false);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
