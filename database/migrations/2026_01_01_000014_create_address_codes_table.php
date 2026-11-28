<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('address_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('state');
            $table->string('lga');
            $table->string('ward')->nullable();
            $table->string('area');
            $table->string('street')->nullable();
            $table->timestamps();

            $table->index('state');
            $table->index('area');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('address_codes');
    }
};
