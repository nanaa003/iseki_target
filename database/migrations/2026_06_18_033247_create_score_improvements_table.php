<?php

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
        Schema::create('score_improvements', function (Blueprint $table) {
            $table->integer('Id_Score_Improvement')->autoIncrement();
            $table->decimal('Target_Value', 10, 2);
            $table->decimal('Actual_Value', 10, 2);
            $table->integer('Id_Category');
            $table->year('Year');
            $table->tinyInteger('Month');
            $table->integer('Id_Team');
            $table->timestamps();

            $table->foreign('Id_Category')->references('Id_Category')->on('categories')->onDelete('cascade');
            $table->foreign('Id_Team')->references('Id_Team')->on('teams')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('score_improvements');
    }
};
