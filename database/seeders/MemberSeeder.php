<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $rows = [];
        for ($i = 0; $i < 20; $i++) {
            $rows[] = [
                'full_name' => $faker->name,
                'nickname' => $faker->firstName,
                'address' => $faker->address,
                'photo' => null,
                'father_id' => null,
                'mother_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('members')->insert($rows);
    }
}
