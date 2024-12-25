<?php

namespace Database\Seeders;

use App\Models\WorkGroup;
use Illuminate\Database\Seeder;

class WorkGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'workgroup' => 'State Pensions Board',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'workgroup' => 'Local Government Pensions Board',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        foreach ($data as $inv) {
            WorkGroup::updateOrCreate($inv);
        }
    }
}
