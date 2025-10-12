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
        Schema::create('mx_user_role', function (Blueprint $table) {
            $table->uuid('user_role_id')->primary();
            $table->timestamps();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->boolean('is_disabled')->default('0');

            $table->unsignedBigInteger('user_id');
            // $table->enum('role', [
            //     'ADMIN', 
            //     'USER', 
            //     'OPERATOR',
            //     'ADMIN_INS2',
            //     'ADMIN_INS3',
            //     'ADMIN_INS4'
            // ])->default('USER');
            $table->string('role', 100)->default('USER');
            $table->string('name', 255);
            $table->text('description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mx_user_role');
    }
};
