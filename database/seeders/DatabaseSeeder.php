<?php

namespace Database\Seeders;

use App\Models\AddressMember;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Member;
use App\Models\Product;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Admin 1',
            'email' => 'admin1@gmail.com',
            'password'=> bcrypt('12345'),
            'level'=> 'admin',
        ]);
        User::create([
            'name' => 'Member 1',
            'email' => 'member1@gmail.com',
            'password'=> bcrypt('12345'),
            'level'=> 'member',
        ]);
        User::create([
            'name' => 'Member 2',
            'email' => 'member2@gmail.com',
            'password'=> bcrypt('12345'),
            'level'=> 'member',
        ]);
        //admin
        Admin::create([
            'name' => 'Admin 1',
            'phone' => '08123456789',
            'image' => 'admin.jpg',
            'ktp' => 'ktp-admin.png',
            'users_id' => 1,
        ]);

        //member
        Member::create([
            'name' => 'Member 1',
            'phone' => '08123456789',
            'image' => 'wajah1.jpg',
            'address' => 'TasikMalaya, singaparna',
            'users_id' => 2,
        ]);
        Member::create([
            'name' => 'Member 2',
            'phone' => '08123456789',
            'image' => 'wajah2.jpg',
            'address' => 'TasikMalaya, singaparna',
            'users_id' => 3,
        ]);
        //category
        Category::create([
            'name'=> 'Roti',
        ]);
        Category::create([
            'name'=> 'Desert',
        ]);
        Category::create([
            'name'=> 'Minuman',
        ]);

        Product::create([
            'name' => 'Roti Coklat',
            'description' => 'Roti bakar adalah roti yang sudah digoreng dan dibakar dengan api yang tinggi. Roti bakar biasanya dibuat dari tepung terigu, tapi juga bisa dari tepung terigu yang sudah ditambah dengan gula, gula aren, dan air. Roti bakar biasanya dihidangkan dengan es krim atau es krim lainnya.',
            'price' => 10000,
            'image' => 'roti-coklat.jpg',
            'category_id' => 1,
        ]);
        Product::create([
            'name' => 'Ketan Susu',  
            'description' => 'Ketan susu adalah makanan dari ketan, gula pasir, dan susu. Ketan susu biasanya dihidangkan dengan es krim atau es teh lainnya.',
            'price' => 15000,
            'image' => 'ketan-susu.jpg',
            'category_id' => 2,
        ]); 
        Product::create([   
            'name' => 'Es Teh', 
            'description' => 'Es teh adalah minuman yang dibuat dari Teh pochi. Es teh biasanya dihidangkan dengan roti atau kue.',   
            'price' => 5000,    
            'image' => 'es-teh.jpg',
            'category_id' => 3,
        ]);
        Product::create([   
            'name' => 'Roti Keju', 
            'description' => 'Roti kukus adalah roti yang sudah digoreng dan dibakar dengan api yang tinggi. Roti kukus biasanya dibuat dari tepung terigu, tapi juga bisa dari tepung terigu yang sudah ditambah dengan gula, gula aren, dan air. Roti kukus biasanya dihidangkan dengan es krim atau es krim lainnya.',   
            'price' => 10000,
            'image' => 'roti-keju.jpg',
            'category_id' => 1,
        ]);
        Product::create([   
            'name' => 'Es Josu', 
            'description' => 'Es josu adalah minuman yang dibuat dari Extra Joss. Es josu biasanya dihidangkan dengan roti atau kue.',   
            'price' => 5000,    
            'image' => 'es-josu.jpg',
            'category_id' => 3,
        ]);
        // AddressMember::create([
        //     'address' => 'TasikMalaya, singaparna',
        //     'benchmark' => 'RT/RW 001/002',
        //     'detail' => 'Rumah Abu',
        //     'member_id' => 1,
        // ]);
        // AddressMember::create([
        //     'address' => 'TasikMalaya, singaparna',
        //     'benchmark' => 'RT/RW 001/002',
        //     'detail' => 'Rumah B',
        //     'member_id' => 2,
        // ]);
    }
}
