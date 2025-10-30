<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'created_at' => now(),
                'created_by' => 'system',
                'is_disabled' => false,
                'name' => 'Inspektorat I',
                'description' => 'Inspektorat I',
            ],
            [
                'created_at' => now(),
                'created_by' => 'system',
                'is_disabled' => false,
                'name' => 'Inspektorat II',
                'description' => 'Inspektorat II',
            ],
            [
                'created_at' => now(),
                'created_by' => 'system',
                'is_disabled' => false,
                'name' => 'Inspektorat III',
                'description' => 'Inspektorat III',
            ],
            [
                'created_at' => now(),
                'created_by' => 'system',
                'is_disabled' => false,
                'name' => 'Inspektorat IV',
                'description' => 'Inspektorat IV',
            ],
        ];
        
        DB::table('master_unit')->insert($data);
    }
}
