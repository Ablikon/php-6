<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Article;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        $user1 = User::create([
            'name' => 'Test User 1',
            'email' => 'user1@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        $user2 = User::create([
            'name' => 'Test User 2',
            'email' => 'user2@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        $moderator = User::create([
            'name' => 'Moderator',
            'email' => 'moderator@example.com',
            'password' => bcrypt('password'),
            'role' => 'moderator',
        ]);

        Article::create([
            'user_id' => $user1->id,
            'title' => 'Article by User 1',
            'content' => 'Content of user 1 article',
        ]);

        Article::create([
            'user_id' => $user2->id,
            'title' => 'Article by User 2',
            'content' => 'Content of user 2 article',
        ]);
    }
}
