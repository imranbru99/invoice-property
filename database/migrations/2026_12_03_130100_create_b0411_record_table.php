<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0411_record', function (Blueprint $table) {
            $table->id();
            $table->string('property_code');
            $table->string('address_line');
            $table->unsignedInteger('unit_count')->default(0);
            $table->date('available_on')->nullable();
            $table->string('priority_band');
            $table->unsignedInteger('quantity_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0411_record');
    }
};
