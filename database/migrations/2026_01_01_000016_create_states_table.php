<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('states', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('code', 4)->unique();
            $table->string('capital')->nullable();
            $table->string('zone')->nullable();
            $table->unsignedSmallInteger('lgas_total')->default(0);
            $table->unsignedSmallInteger('lgas_participating')->nullable();
            $table->string('committee_status')->default('Not yet constituted');
            $table->string('implementation_status')->default('Engagement');
            $table->text('summary')->nullable();
            $table->string('focal_officer')->nullable();
            $table->string('focal_email')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('states');
    }
};
