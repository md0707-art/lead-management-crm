<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('leads', function (Blueprint $table) {
            // Remove duplicate columns that will come from parties table
            $table->dropColumn(['email', 'phone', 'company_name']);
            // Optionally: keep city and country if they're specific to lead location
            // Note: We're keeping city and country as they might be lead-specific location
            // different from party's location (e.g., branch office vs head office)
        });
    }

    public function down()
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('email', 150)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('company_name', 150)->nullable();
        });
    }
};