<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostCreationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function authenticated_user_can_create_a_post()
    {
        $this->withoutExceptionHandling();
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($user)->post('/posts', [
            'title' => 'New Post Title',
            'excerpt' => 'This is the excerpt.',
            'content' => 'This is the content of the new post.',
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        $post = \App\Models\Post::first();

        $response->assertRedirect(route('posts.show', $post));
        $this->assertDatabaseHas('posts', ['title' => 'New Post Title']);
    }

    /** @test */
    public function unauthenticated_user_cannot_create_a_post()
    {
        $category = Category::factory()->create();

        $response = $this->post('/posts', [
            'title' => 'New Post Title',
            'excerpt' => 'This is the excerpt.',
            'content' => 'This is the content of the new post.',
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        $response->assertRedirect('/login');
    }
}
