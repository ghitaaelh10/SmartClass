<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'teacher', 'student', 'parent'])->default('student');
            $table->string('cv_path')->nullable();
            $table->string('photo_path')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->boolean('is_approved')->default(false);
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'cv_path', 'photo_path', 'parent_id', 'is_approved']);
        });
    }
};