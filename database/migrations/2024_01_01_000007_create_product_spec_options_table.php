<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_spec_options', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained('products');
            $table->foreignId('specification_id')->constrained('specifications');
            $table->foreignId('option_specification_id')->constrained('specifications');
            $table->primary(['product_id', 'specification_id', 'option_specification_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_spec_options');
    }
};
