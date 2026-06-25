<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('type_users')->insertOrIgnore([
            ['Id_Type_User' => 1, 'Nme_Type_User' => 'Admin'],
            ['Id_Type_User' => 2, 'Nme_Type_User' => 'Leader'],
            ['Id_Type_User' => 3, 'Nme_Type_User' => 'Team'],
        ]);

        $this->command->info('Seeder berhasil: type_users (Admin, Leader, Team)');
    }
}
