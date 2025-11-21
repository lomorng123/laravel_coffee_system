<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pro_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('emp_id')->constrained('employees')->onDelete('cascade');
            $table->decimal('price', 8, 2);
            $table->tinyInteger('status')->default(1);
            $table->dateTime('datetime')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_prices');
    }
};
