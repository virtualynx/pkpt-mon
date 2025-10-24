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
            $table->string('password')->nullable()->change();
            $table->string('email')->nullable();
            $table->text('avatar')->nullable();
        });

        // Create a temporary column for the string ID
        Schema::table('user', function (Blueprint $table) {
            $table->uuid('temp_id')->nullable()->after('user_id');
        });

        // Copy data from id to temp_id
        DB::statement('UPDATE user SET temp_id = user_id');

        Schema::table('user', function (Blueprint $table) {
            // Remove auto increment first by modifying the column
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });

        // Drop the primary key and auto increment
        Schema::table('user', function (Blueprint $table) {
            $table->dropPrimary(); // Drops the primary key
            $table->dropColumn('user_id'); // Drops the auto increment column
        });

        // Rename temp_id to id and make it primary
        Schema::table('user', function (Blueprint $table) {
            // $table->uuid('temp_id')->primary()->change();
            $table->renameColumn('temp_id', 'user_id');
            $table->primary('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user', function (Blueprint $table) {
            $table->string('password')->nullable(false)->change();
            $table->dropColumn('email');
            $table->dropColumn('avatar');
        });

        // Create temporary auto increment column
        Schema::table('user', function (Blueprint $table) {
            $table->unsignedBigInteger('temp_id')->autoIncrement()->after('user_id');
        });

        // Copy data back (only numeric values)
        DB::statement('UPDATE user SET temp_id = CAST(user_id AS UNSIGNED) WHERE user_id REGEXP \"^[0-9]+$\"');

        // Drop the string primary key
        Schema::table('user', function (Blueprint $table) {
            $table->dropPrimary();
            $table->dropColumn('user_id');
        });

        // Rename temp_id to id and make it primary
        Schema::table('user', function (Blueprint $table) {
            $table->renameColumn('temp_id', 'user_id');
            $table->primary('user_id');
        });
    }
};
