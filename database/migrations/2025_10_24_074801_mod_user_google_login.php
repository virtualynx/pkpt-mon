<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user', function (Blueprint $table) {
            $table->uuid('created_by')->nullable()->change();
            $table->uuid('updated_by')->nullable()->change();

            $table->boolean('is_google_login')->default('0')->after('avatar');
        });

        Schema::table('schedule', function (Blueprint $table) {
            $table->uuid('created_by')->nullable()->change();
            $table->uuid('updated_by')->nullable()->change();
        });

        Schema::table('master_unit', function (Blueprint $table) {
            $table->uuid('created_by')->nullable()->change();
            $table->uuid('updated_by')->nullable()->change();
        });

        Schema::table('mx_user_role', function (Blueprint $table) {
            $table->uuid('created_by')->nullable()->change();
            $table->uuid('updated_by')->nullable()->change();

            $table->uuid('user_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user', function (Blueprint $table) {
            $table->dropColumn('is_google_login');
            
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
        });

        Schema::table('schedule', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
        });

        Schema::table('master_unit', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
        });

        Schema::table('mx_user_role', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->unsignedBigInteger('user_id')->nullable();
        });
    }
};
