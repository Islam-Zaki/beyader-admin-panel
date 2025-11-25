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
        Schema::table('admins', function (Blueprint $table) {
            if (!Schema::hasColumn('admins', 'academic_owner_id')) {
                $table->unsignedInteger('academic_owner_id')->nullable()->after('email');
                $table->foreign('academic_owner_id')->references('id')->on('academicOwners');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            if (Schema::hasColumn('admins', 'academic_owner_id')) {
                try {
                    $table->dropForeign(['academic_owner_id']);
                } catch (\Throwable $e) {
                    // If the foreign key doesn't exist, we can ignore the error.
                }
                $table->dropColumn('academic_owner_id');
            }
        });
    }
};

