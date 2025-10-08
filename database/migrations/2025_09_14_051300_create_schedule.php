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
        Schema::create('schedule', function (Blueprint $table) {
            $table->uuid('sch_id')->primary();
            $table->timestamps();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->boolean('is_disabled')->default('0');
            
            // $table->enum('status', ['draft', 'process', 'verified'])->default('process');

            $table->string('name', 500);
            $table->text('description')->nullable();
            $table->boolean('is_pkpt')->default('0');

            $table->timestamp('planned_from')->nullable();
            $table->timestamp('planned_to')->nullable();
            
            $table->timestamp('realized_from')->nullable();
            $table->timestamp('realized_to')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedule');
    }
};
