<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('student')->after('email'); // admin | student
            $table->string('class_name')->nullable()->after('role');
            $table->integer('points')->default(0)->after('class_name');
            $table->string('status')->default('active')->after('points'); // active | inactive
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'class_name', 'points', 'status']);
        });
    }
};
