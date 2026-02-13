<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class test extends Seeder
{
    
    public function run(): void
    {
        \App\Models\User::factory(2)->create();
    }
}
