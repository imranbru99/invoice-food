<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0137_record', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no');
            $table->string('bill_to');
            $table->date('issued_on')->nullable();
            $table->string('table_code');
            $table->text('pass_note')->nullable();
            $table->boolean('approved_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0137_record');
    }
};
