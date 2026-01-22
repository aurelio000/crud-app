<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Book;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat admin
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@perpustakaan.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Buat user biasa
        $user = User::create([
            'name' => 'User Biasa',
            'email' => 'user@perpustakaan.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);

        // Data buku contoh
        $books = [
            [
                'title' => 'Pemrograman Laravel untuk Pemula',
                'author' => 'Budi Santoso',
                'publication_year' => 2023,
                'isbn' => '978-623-123-456-7',
                'description' => 'Buku panduan lengkap belajar Laravel dari dasar',
                'status' => 'available',
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Algoritma dan Struktur Data',
                'author' => 'Rina Wijaya',
                'publication_year' => 2022,
                'isbn' => '978-623-123-457-4',
                'description' => 'Konsep dasar algoritma dan struktur data dengan implementasi PHP',
                'status' => 'available',
                'user_id' => $admin->id,
            ],
            [
                'title' => 'Database Management System',
                'author' => 'Ahmad Fauzi',
                'publication_year' => 2021,
                'isbn' => '978-623-123-458-1',
                'description' => 'Panduan mengelola database MySQL',
                'status' => 'borrowed',
                'user_id' => $user->id,
            ],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}