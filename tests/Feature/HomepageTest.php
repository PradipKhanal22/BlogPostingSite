<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function homepage_loads_correctly()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /** @test */
    public function homepage_displays_latest_posts()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $post1 = Post::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'excerpt' => 'excerpt',
            'published_at' => now()->subDay()
        ]);
        $post2 = Post::factory()->create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'excerpt' => 'excerpt',
            'published_at' => now()
        ]);

        $response = $this->get('/');

        $response->assertSee($post2->title);
        $response->assertSee($post1->title);
    }
}
