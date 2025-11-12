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
        Schema::table('menu_options', function (Blueprint $table) {
            $table->boolean('is_required_default')->default(false)->after('option_name'); // Add the boolean field with a default value
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu_options', function (Blueprint $table) {
            $table->dropColumn('is_required_default'); // Remove the boolean field
        });
    }
};
