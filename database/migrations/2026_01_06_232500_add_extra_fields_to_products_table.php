<?php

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
        Schema::table('products', function (Blueprint $table) {
            // Check if column doesn't exist before adding (safeguard since we added via tinker)
            if (!Schema::hasColumn('products', 'primary_image')) {
                $table->text('primary_image')->nullable();
            }
            if (!Schema::hasColumn('products', 'image_from_csv')) {
                $table->text('image_from_csv')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['primary_image', 'image_from_csv']);
        });
    }
};
