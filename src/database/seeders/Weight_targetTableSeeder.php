<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Weight_targetTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $target_weight = [
            "46.5"
        ];

        foreach ($target_weights as $target_weight) {
            DB::table('target_weights')->insert([
                'content' => $content,
            ]);
        }
    }
}
