<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lead_activities', function (Blueprint $table) {
            $table->id();

            

            $table->unsignedBigInteger('lead_id');

            $table->string('activity_type', 100);
            $table->date('activity_date');
            $table->text('remarks')->nullable();
            $table->date('next_followup_date')->nullable();


            $table->timestamps();

            $table->foreign('lead_id')->references('id')->on('leads')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_activities');
    }
};
