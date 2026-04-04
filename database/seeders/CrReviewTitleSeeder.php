<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CrReviewTitle;

class CrReviewTitleSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'tenant_id' => 2,
                'title' => 'Food Quality',
                'type' => 'star',
                'status' => 'active',
            ],
            [
                'tenant_id' => 2,
                'title' => 'Service',
                'type' => 'star',
                'status' => 'active',
            ],
            [
                'tenant_id' => 2,
                'title' => 'Cleanliness',
                'type' => 'star',
                'status' => 'active',
            ],
            [
                'tenant_id' => 2,
                'title' => 'Overall Experience',
                'type' => 'star',
                'status' => 'active',
            ],
            [
                'tenant_id' => 2,
                'title' => 'Feedback',
                'type' => 'text',
                'status' => 'active',
            ],
        ];

        foreach ($data as $item) {
            CrReviewTitle::create($item);
        }
    }
}