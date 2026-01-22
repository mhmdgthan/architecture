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
        Schema::table('services', function (Blueprint $table) {
            $table->string('section_title')->nullable()->after('sort_order');
            $table->string('section_subtitle')->nullable()->after('section_title');
            $table->string('button_text')->nullable()->after('section_subtitle');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['section_title', 'section_subtitle', 'button_text']);
        });
    }
};
