<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('digital_stories', function (Blueprint $table): void {
            $table->string('tracking_code', 50)
                ->nullable()
                ->unique()
                ->after('order_code')
                ->comment('Kode resi unik dari BucketFlow ERP (jembatan integrasi 1-to-1)');
        });
    }

    public function down(): void
    {
        Schema::table('digital_stories', function (Blueprint $table): void {
            $table->dropUnique(['tracking_code']);
            $table->dropColumn('tracking_code');
        });
    }
};
