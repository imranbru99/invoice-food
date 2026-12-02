<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0137_supply', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->date('next_delivery')->nullable();
            $table->string('contact_name');
            $table->boolean('quality_ok')->default(false);
            $table->text('supply_note')->nullable();
            $table->string('currency_code');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0137_supply');
    }
};
