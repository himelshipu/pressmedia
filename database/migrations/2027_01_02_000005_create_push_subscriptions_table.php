<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::create('push_subscriptions', function (Blueprint $table) {
            $table->id();
            // Readers have no account, so a subscription usually belongs to nobody.
            $table->nullableMorphs('subscribable');
            $endpoint = $table->string('endpoint', 1024);

            // One byte per character, so MySQL can index the whole address.
            if (in_array(Schema::getConnection()->getDriverName(), ['mysql', 'mariadb'], true)) {
                $endpoint->charset('ascii')->collation('ascii_bin');
            }

            $table->string('public_key')->nullable();
            $table->string('auth_token')->nullable();
            $table->string('content_encoding')->nullable();
            $table->timestamps();

            $table->unique('endpoint');
        });

        Schema::table('news', function (Blueprint $table) {
            $table->timestamp('pushed_at')->nullable()->after('announced_at');
        });
    }

    public function down(): void
    {
        Schema::table('news', fn (Blueprint $table) => $table->dropColumn('pushed_at'));
        Schema::dropIfExists('push_subscriptions');
    }
};
