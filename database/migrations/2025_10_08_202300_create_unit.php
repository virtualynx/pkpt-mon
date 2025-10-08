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
        Schema::create('master_unit', function (Blueprint $table) {
            $table->id('unit_id');
            $table->timestamps();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->boolean('is_disabled')->default('0');
            
            // $table->enum('status', ['draft', 'process', 'verified'])->default('process');

            $table->string('name', 500);
            $table->text('description')->nullable();
        });

        Schema::table('schedule', function (Blueprint $table) {
            $table->unsignedBigInteger ('unit_id')->after('is_disabled');

            $table
                ->foreign('unit_id')
                ->references('unit_id')
                ->on('master_unit')
                ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schedule', function (Blueprint $table) {
            $table->dropForeign(['unit_id']);
            $table->dropColumn('unit_id');
        });

        Schema::dropIfExists('master_unit');
    }
};
