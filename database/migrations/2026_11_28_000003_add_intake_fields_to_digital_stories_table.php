<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('digital_stories', function (Blueprint $table): void {
            $table->string('intake_token', 64)->nullable()->unique()->after('slug');
            $table->dateTime('intake_submitted_at')->nullable()->after('intake_token');
            $table->boolean('intake_unlocked')->default(false)->after('intake_submitted_at');
            $table->dateTime('published_at')->nullable()->after('expired_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('digital_stories', function (Blueprint $table): void {
            $table->dropUnique(['intake_token']);
            $table->dropColumn([
                'intake_token',
                'intake_submitted_at',
                'intake_unlocked',
                'published_at',
            ]);
        });
    }
};
