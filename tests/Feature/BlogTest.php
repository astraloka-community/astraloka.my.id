<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows blog index page', function () {
    $this->get(route('blog.index'))->assertOk();
});

it('shows published posts on blog index', function () {
    $user = User::factory()->create();
    $post = Post::factory()->published()->create(['user_id' => $user->id]);

    $this->get(route('blog.index'))->assertSee($post->title);
});

it('does not show draft posts on blog index', function () {
    $user = User::factory()->create();
    $post = Post::factory()->draft()->create(['user_id' => $user->id]);

    $this->get(route('blog.index'))->assertDontSee($post->title);
});

it('shows single post page', function () {
    $user = User::factory()->create();
    $post = Post::factory()->published()->create(['user_id' => $user->id]);

    $this->get(route('blog.show', $post->slug))
        ->assertOk()
        ->assertSee($post->title);
});

it('returns 404 for draft post on show page', function () {
    $user = User::factory()->create();
    $post = Post::factory()->draft()->create(['user_id' => $user->id]);

    $this->get(route('blog.show', $post->slug))->assertNotFound();
});

it('shows category page with its posts', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $post = Post::factory()->published()->create(['user_id' => $user->id, 'category_id' => $category->id]);

    $this->get(route('blog.category', $category->slug))
        ->assertOk()
        ->assertSee($post->title);
});

it('shows tag page with its posts', function () {
    $user = User::factory()->create();
    $tag = Tag::factory()->create();
    $post = Post::factory()->published()->create(['user_id' => $user->id]);
    $post->tags()->attach($tag);

    $this->get(route('blog.tag', $tag->slug))
        ->assertOk()
        ->assertSee($post->title);
});

it('returns 404 for unknown post slug', function () {
    $this->get(route('blog.show', 'tidak-ada'))->assertNotFound();
});

it('returns 404 for unknown category slug', function () {
    $this->get(route('blog.category', 'tidak-ada'))->assertNotFound();
});
