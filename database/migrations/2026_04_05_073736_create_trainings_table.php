<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->string('training_name')->unique();
            $table->string('slug')->unique()->index();
            $table->text('training_description')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->integer('required_hours');
            $table->integer('completed_hours')->default(0);
            $table->integer('remaining_hours')->nullable()->default(0);
            $table->foreignIdFor(User::class,'created_by')->constrained('users')->cascadeOnDelete()->cascadeOnUpdate();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trainings');
    }
};
