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
       Schema::create('stores', function (Blueprint $table) {
    $table->id();

    $table->string('name');
    $table->string('type');
    $table->string('phone')->nullable();
    $table->string('image')->nullable();

    $table->decimal('delivery_fee', 10, 2)->default(0);
    $table->decimal('minimum_order', 10, 2)->default(0);
    $table->integer('delivery_time')->default(20);

    $table->boolean('is_open')->default(true);
    $table->boolean('is_active')->default(true);

    $table->timestamps();
});
    } 

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
