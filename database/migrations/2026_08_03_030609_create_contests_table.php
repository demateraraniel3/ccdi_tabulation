<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contests', function (Blueprint $table) {

            $table->id();

            $table->string('name');

            $table->string('type');

            $table->integer('judge_limit');

            $table->integer('contestant_limit');

            $table->string('tabulator_name');

            $table->string('logo')->nullable();

            $table->string('pageant_logo')->nullable();

            $table->boolean('is_active')->default(false);

            $table->boolean('is_completed')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contests');
    }
};
