<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            
            $table->string('doc_code', 50)->nullable()->comment('Document code e.g. Lead');
            
            $table->string('lead_name', 150); 
            $table->string('company_name', 150)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('phone', 50)->nullable();

            $table->unsignedBigInteger('lead_source_id')->nullable()->index();
            $table->unsignedBigInteger('lead_status_id')->nullable()->index();

            $table->unsignedBigInteger('assigned_to')->nullable()->index()->comment('users.id');
            $table->unsignedBigInteger('created_by')->nullable()->index()->comment('users.id who create the lead');

            $table->text('description')->nullable();
            $table->decimal('expected_value', 12, 2)->nullable();

            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('country', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};