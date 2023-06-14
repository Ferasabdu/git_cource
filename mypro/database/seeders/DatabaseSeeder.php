<?php

namespace Database\Seeders;

use App\Models\Pos;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $java=Tag::create(['tag'=>'java']);
        $c=Tag::create(['tag'=>])
    }
}
