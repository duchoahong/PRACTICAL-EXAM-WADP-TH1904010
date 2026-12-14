<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Product', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('ProductType', 3);
            $table->string('ProductCode', 6);
            $table->string('ProductName', 50)->nullable();
            $table->decimal('Quantity', 18, 2)->default(0);
            $table->string('Note', 60)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Product');
    }
};
