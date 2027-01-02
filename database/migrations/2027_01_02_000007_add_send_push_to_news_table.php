<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        // Chosen by an editor who may send alerts; breaking alone sends nothing.
        Schema::table('news', function (Blueprint $table) {
            $table->boolean('send_push')->default(false)->after('is_live');
        });
    }

    public function down(): void
    {
        Schema::table('news', fn (Blueprint $table) => $table->dropColumn('send_push'));
    }
};
