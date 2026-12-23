<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('name');
            $table->string('species');
            $table->string('breed')->nullable();
            $table->unsignedInteger('age');
            $table->enum('gender', ['male', 'female']);
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();

            $table->enum('status', ['available', 'adopted'])
                ->default('available');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
