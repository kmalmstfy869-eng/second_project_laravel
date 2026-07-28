<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class categoryseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
DB::table("categories")->insert([
    [
        "name"=>"Lifestyle",
        "slug"=>"lifestyle"
    ],
    [
        "name"=>"Travel",
        "slug"=>"travel"
    ],
    [
        "name"=>"Food",
        "slug"=>"food"
    ],
    [
        "name"=>"Beauty",
        "slug"=>"beauty"
    ],
    [
        "name"=>"Experience",
        "slug"=>"experience"
    ],
    [
        "name"=>"Explore",
        "slug"=>"explore"
    ],
    [
        "name"=>"Music",
        "slug"=>"music"
    ]]
    );
}


}




