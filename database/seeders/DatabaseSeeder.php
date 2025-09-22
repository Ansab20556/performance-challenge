<?php

namespace Database\Seeders;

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

        User::factory(50)->create()->each(function($user){
            Article::factory(4)->create(['user_id' => $user->id])->each(function($article){
                Comment::factory(5)->create([
                    'article_id' => $article->id,
                    'user_id' => User::inRandomOrder()->first()->id
                ]);
            });
        });

    }
}
