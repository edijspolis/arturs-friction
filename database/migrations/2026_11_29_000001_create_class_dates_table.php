<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_dates', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->time('start_time')->default('16:30');
            $table->time('end_time')->default('18:30');
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('note')->nullable();
            $table->timestamps();
        });

        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_date_id')->constrained()->cascadeOnDelete();
            $table->string('parent_name');
            $table->string('parent_phone', 40);
            $table->string('child_name');
            $table->string('child_phone', 40);
            $table->unsignedSmallInteger('birth_year');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
        Schema::dropIfExists('class_dates');
    }
};
