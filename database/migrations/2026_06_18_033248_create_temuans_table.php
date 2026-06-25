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
        Schema::create('temuans', function (Blueprint $table) {
            $table->integer('Id_Temuan')->autoIncrement();
            $table->string('Desc_Temuan', 1000);
            $table->string('Path_Photo_Temuan_1', 255)->nullable();
            $table->string('Path_Photo_Temuan_2', 255)->nullable();
            $table->string('NIK_Penemu', 50)->nullable();
            $table->date('Date_Temuan');
            $table->string('Status', 10);
            $table->string('Desc_Improvement', 1000)->nullable();
            $table->string('Path_Photo_Improvement_1', 255)->nullable();
            $table->string('Path_Photo_Improvement_2', 255)->nullable();
            $table->string('NIK_PIC_Proses', 50)->nullable();
            $table->date('Date_Improvement')->nullable();
            $table->integer('Id_Category');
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
        Schema::dropIfExists('temuans');
    }
};
