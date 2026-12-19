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
        Schema::table('users', function (Blueprint $table) {
            $table->string('nisn', 20)->nullable()->unique()->after('email');
            $table->string('class_name', 50)->nullable()->index()->after('nisn');
            $table->string('major', 50)->nullable()->index()->after('class_name');
            $table->string('gender', 10)->nullable()->after('major');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['class_name']);
            $table->dropIndex(['major']);
            $table->dropColumn(['nisn', 'class_name', 'major', 'gender']);
        });
    }
};
