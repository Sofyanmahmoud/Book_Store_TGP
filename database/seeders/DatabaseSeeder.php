<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'type' => 'admin',
            'status' => 'approved',
        ]);

        echo "✅ Admin created - Username: admin, Password: password\n";

        // Create Categories
        $categories = [
            'Fiction',
            'Science Fiction',
            'Mystery',
            'Romance',
            'Thriller',
            'Fantasy',
            'Biography',
            'History',
            'Science',
            'Technology',
            'Self-Help',
            'Business',
        ];

        foreach ($categories as $categoryName) {
            Category::create(['name' => $categoryName]);
        }

        echo "✅ Created " . count($categories) . " categories\n";

        // Create Sample Author
        $author = User::create([
            'name' => 'John Author',
            'username' => 'johnauthor',
            'password' => Hash::make('password'),
            'type' => 'author',
            'status' => 'approved',
        ]);

        $author->author()->create([
            'bio' => 'Award-winning author with over 20 years of experience',
            'country' => 'USA',
        ]);

        echo "✅ Sample author created - Username: johnauthor, Password: password\n";

        // Create Sample Customer
        $customer = User::create([
            'name' => 'Jane Customer',
            'username' => 'janecustomer',
            'password' => Hash::make('password'),
            'type' => 'customer',
            'status' => 'approved',
        ]);

        $customer->customer()->create([
            'phone' => '+1234567890',
            'address' => '123 Main Street, New York, NY 10001',
        ]);

        echo "✅ Sample customer created - Username: janecustomer, Password: password\n";

        echo "\n🎉 Database seeded successfully!\n";
        echo "\n📝 Test Credentials:\n";
        echo "   Admin: admin / password\n";
        echo "   Author: johnauthor / password\n";
        echo "   Customer: janecustomer / password\n";
    }
}
