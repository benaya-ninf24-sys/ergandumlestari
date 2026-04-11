<?php

namespace Database\Seeders;

use App\Models\Tax;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaxSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $taxes = [
            [
                'name' => 'PPN 10%',
                'rate' => 10.00,
                'description' => 'Pajak Pertambahan Nilai 10%',
                'is_active' => true,
            ],
            [
                'name' => 'PPN 5%',
                'rate' => 5.00,
                'description' => 'Pajak Pertambahan Nilai 5%',
                'is_active' => true,
            ],
            [
                'name' => 'PPh 15%',
                'rate' => 15.00,
                'description' => 'Pajak Penghasilan 15%',
                'is_active' => false,
            ],
        ];

        foreach ($taxes as $tax) {
            Tax::updateOrCreate(
                ['name' => $tax['name']],
                $tax
            );
        }
    }
}
