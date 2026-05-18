<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            ['table_number' => '1', 'capacity' => 2],
            ['table_number' => '2', 'capacity' => 2],
            ['table_number' => '3', 'capacity' => 2],
            ['table_number' => '4', 'capacity' => 4],
            ['table_number' => '5', 'capacity' => 4],
            ['table_number' => '6', 'capacity' => 4],
            ['table_number' => '7', 'capacity' => 4],
            ['table_number' => '8', 'capacity' => 6],
            ['table_number' => '9', 'capacity' => 6],
            ['table_number' => '10', 'capacity' => 8],
        ];

        foreach ($tables as $table) {
            Table::firstOrCreate(['table_number' => $table['table_number']], [
                'capacity' => $table['capacity'],
                'status'   => 'available',
            ]);
        }
    }
}
