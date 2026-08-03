<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('criteria', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exposure_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name');

            $table->decimal('percentage',5,2);

            $table->decimal('min_score',5,2);

            $table->decimal('max_score',5,2);

            $table->integer('sort_order');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criteria');
    }
};
