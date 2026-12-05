<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'title' => 'Menalar Tuhan',
                'author' => 'Franz Magnis-Suseno',
                'image' => 'buku4.jpg',
                'year' => null,
                'category' => 'Filsafat',
                'synopsis' => 'Buku ini membahas pemikiran tentang Tuhan, agama, dan filsafat secara kritis.',
                'stock' => 1,
            ],
            [
                'title' => 'Bumi',
                'author' => 'Tere Liye',
                'image' => 'buku3.jpg',
                'year' => '2014',
                'category' => 'Fantasi',
                'synopsis' => 'Novel Bumi menceritakan petualangan Raib, seorang remaja yang memiliki kemampuan istimewa dan menemukan dunia paralel.',
                'stock' => 1,
            ],
            [
                'title' => 'Dunia Sophie',
                'author' => 'Jostein Gaarder',
                'image' => 'buku5.jpg',
                'year' => '1991',
                'category' => 'Filsafat',
                'synopsis' => 'Novel ini memperkenalkan sejarah dan pemikiran filsafat melalui perjalanan seorang gadis bernama Sophie.',
                'stock' => 1,
            ],
            [
                'title' => 'Animal Farm',
                'author' => 'George Orwell',
                'image' => 'buku7.jpg',
                'year' => '1945',
                'category' => 'Fiksi Politik',
                'synopsis' => 'Kisah alegori tentang sekelompok hewan yang melakukan pemberontakan dan membangun tatanan baru di peternakan.',
                'stock' => 1,
            ],
            [
                'title' => 'Animal Farm',
                'author' => 'George Orwell',
                'image' => 'buku8.jpg',
                'year' => '1945',
                'category' => 'Fiksi Politik',
                'synopsis' => 'Kisah alegori tentang sekelompok hewan yang melakukan pemberontakan dan membangun tatanan baru di peternakan.',
                'stock' => 1,
            ],
            [
                'title' => 'Seporsi Mie Ayam Sebelum Mati',
                'author' => 'Brian Khrisna',
                'image' => 'buku2.jpg',
                'year' => null,
                'category' => 'Fiksi',
                'synopsis' => 'Novel yang mengangkat kisah kehidupan, pergulatan batin, dan perjalanan seseorang dalam memaknai hidup.',
                'stock' => 1,
            ],
            [
                'title' => 'Madilog',
                'author' => 'Tan Malaka',
                'image' => 'buku1.jpg',
                'year' => '1943',
                'category' => 'Filsafat / Politik',
                'synopsis' => 'Buku ini membahas metode berpikir berdasarkan materialisme, dialektika, dan logika untuk mendorong pemikiran kritis.',
                'stock' => 1,
            ],
            [
                'title' => 'Politik Hukum Pembentukan Undang-Undang',
                'author' => 'Zainal Arifin Mochtar',
                'image' => 'buku9.jpg',
                'year' => null,
                'category' => 'Hukum',
                'synopsis' => 'Buku ini membahas politik hukum dan proses pembentukan peraturan perundang-undangan.',
                'stock' => 1,
            ],
            [
                'title' => 'Perang yang Tidak Akan Kita Menangkan',
                'author' => 'Buku',
                'image' => 'buku10.jpg',
                'year' => null,
                'category' => null,
                'synopsis' => 'Informasi sinopsis buku ini belum tersedia.',
                'stock' => 1,
            ],
            [
                'title' => 'Animal Farm',
                'author' => 'George Orwell',
                'image' => 'buku11.jpg',
                'year' => '1945',
                'category' => 'Fiksi Politik',
                'synopsis' => 'Kisah alegori tentang sekelompok hewan yang melakukan pemberontakan dan membangun tatanan baru di peternakan.',
                'stock' => 1,
            ],
        ];

        foreach ($books as $book) {
            Book::firstOrCreate(
                ['image' => $book['image']],
                $book
            );
        }
    }
}