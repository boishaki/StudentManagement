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
        Schema::create('courses', function (Blueprint $table) {
            $table->id(); // id (PK)
            $table->string('name'); // name
            $table->string('code')->unique(); // code (unique)
            $table->integer('credit'); // credit
            $table->unsignedBigInteger('teacher_id'); // teacher_id (FK)
            $table->timestamps(); // created_at & updated_at

            // Foreign key constraint
            $table->foreign('teacher_id')->references('id')->on('teachers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
