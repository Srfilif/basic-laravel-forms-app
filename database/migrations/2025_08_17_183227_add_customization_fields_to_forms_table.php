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
        Schema::table('forms', function (Blueprint $table) {
            $table->string('primary_color')->nullable()->default('#3B82F6');
            $table->string('secondary_color')->nullable()->default('#1E40AF');
            $table->string('font_family')->nullable()->default('Inter');
            $table->string('background_image')->nullable();
            $table->string('banner_image')->nullable();
            $table->boolean('show_banner')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('forms', function (Blueprint $table) {
            $table->dropColumn([
                'primary_color',
                'secondary_color',
                'font_family',
                'background_image',
                'banner_image',
                'show_banner',
            ]);
        });
    }
};
