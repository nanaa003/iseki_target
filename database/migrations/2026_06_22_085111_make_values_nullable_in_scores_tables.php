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
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE score_target MODIFY Target_Value DECIMAL(10,2) NULL');
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE score_target MODIFY Actual_Value DECIMAL(10,2) NULL');
        
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE score_improvements MODIFY Target_Value DECIMAL(10,2) NULL');
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE score_improvements MODIFY Actual_Value DECIMAL(10,2) NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE score_target MODIFY Target_Value DECIMAL(10,2) NOT NULL');
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE score_target MODIFY Actual_Value DECIMAL(10,2) NOT NULL');
        
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE score_improvements MODIFY Target_Value DECIMAL(10,2) NOT NULL');
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE score_improvements MODIFY Actual_Value DECIMAL(10,2) NOT NULL');
    }
};
