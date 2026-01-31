<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $total = 1000;
        $chunkSize = 100;

        for ($created = 0; $created < $total; $created += $chunkSize) {
            Product::factory($chunkSize)->create();
            $this->command->info(sprintf("  %d products created successfully", min($created + $chunkSize, $total)));
        }

        $this->command->info('  All %d products created successfully', $total);

    }
}   
