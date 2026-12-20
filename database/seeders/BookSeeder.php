<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;          // at the top, under the other use lines
class BookSeeder extends Seeder
{

    public function run(): void
    {
        Book::create([
            'title'  => 'Noli Me Tangere',
            'author' => 'Jose Rizal',
            'year'   => 1887,
        ]);
        Book::create([
            'title'  => 'Florante at Laura',
            'author' => 'Francisco Balagtas',
            'year'   => 1838,
        ]);
    }
}
