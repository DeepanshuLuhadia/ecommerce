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
        Schema::table('users', function (Blueprint $table) {
            $table->string('mobile')->nullable()->unique();
            $table->string('country')->nullable();
            $table->enum('type', ['domestic_retail', 'domestic_distributor', 'foreign_retail', 'foreign_distributor'])->default('domestic_retail');
            $table->enum('preferred_mode', ['basic', 'luke'])->default('basic');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['mobile', 'country', 'type', 'preferred_mode']);
        });
    }
};
