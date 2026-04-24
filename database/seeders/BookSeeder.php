<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['title' => 'Laravel untuk Pemula', 'author' => 'Budi Santoso', 'publisher' => 'Informatika', 'year' => 2022, 'stock' => 10],
            ['title' => 'PHP Modern', 'author' => 'Siti Aminah', 'publisher' => 'Gramedia', 'year' => 2021, 'stock' => 5],
            ['title' => 'Clean Code', 'author' => 'Robert C. Martin', 'publisher' => 'Prentice Hall', 'year' => 2008, 'stock' => 6],
            ['title' => 'Refactoring', 'author' => 'Martin Fowler', 'publisher' => 'Addison-Wesley', 'year' => 2018, 'stock' => 4],
            ['title' => 'Design Patterns', 'author' => 'Erich Gamma', 'publisher' => 'Addison-Wesley', 'year' => 1994, 'stock' => 3],
            ['title' => 'Eloquent JavaScript', 'author' => 'Marijn Haverbeke', 'publisher' => 'No Starch Press', 'year' => 2018, 'stock' => 7],
            ['title' => 'You Dont Know JS Yet', 'author' => 'Kyle Simpson', 'publisher' => 'Independently Published', 'year' => 2020, 'stock' => 8],
            ['title' => 'The Pragmatic Programmer', 'author' => 'Andrew Hunt', 'publisher' => 'Addison-Wesley', 'year' => 2019, 'stock' => 5],
            ['title' => 'Domain-Driven Design', 'author' => 'Eric Evans', 'publisher' => 'Addison-Wesley', 'year' => 2003, 'stock' => 2],
            ['title' => 'Head First Design Patterns', 'author' => 'Eric Freeman', 'publisher' => "O'Reilly", 'year' => 2021, 'stock' => 6],
            ['title' => 'Belajar SQL Praktis', 'author' => 'Rudi Hartono', 'publisher' => 'Elex Media', 'year' => 2020, 'stock' => 9],
            ['title' => 'Algoritma dan Struktur Data', 'author' => 'Nia Kurnia', 'publisher' => 'Andi Offset', 'year' => 2019, 'stock' => 11],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                [
                    'title' => $book['title'],
                    'author' => $book['author'],
                ],
                [
                    'publisher' => $book['publisher'],
                    'year' => $book['year'],
                    'stock' => $book['stock'],
                ]
            );
        }
    }
}
