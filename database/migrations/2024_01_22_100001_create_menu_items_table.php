<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('canteen_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('description');
            $table->decimal('price', 8, 2);
            $table->string('image')->nullable();
            $table->enum('cuisine', ['Indian', 'Chinese', 'Mexican', 'Fast Food']);
            $table->string('category');
            $table->decimal('rating', 3, 1)->default(4.0);
            $table->boolean('available')->default(true);
            $table->boolean('featured')->default(false);
            $table->boolean('is_veg')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('menu_items');
    }
};