<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $categories = Category::all();
        $tags = Tag::all();

        if ($users->isEmpty() || $categories->isEmpty()) {
            $this->command->info('Cannot seed posts without users and categories. Please run UserSeeder and CategorySeeder first.');
            return;
        }

        Post::factory(30)->make()->each(function ($post) use ($users, $categories, $tags) {
            $post->user_id = $users->random()->id;
            $post->category_id = $categories->random()->id;
            $post->save();

            if ($tags->isNotEmpty()) {
                $post->tags()->attach(
                    $tags->random(rand(1, 5))->pluck('id')->toArray()
                );
            }
        });
    }
}
