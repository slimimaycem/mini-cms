<?php

use App\Models\Post;
use App\Models\Tag;

it('lists the tags with their published post count', function () {
    $tag = Tag::factory()->create();
    Post::factory()->published()->count(2)->create()->each(fn (Post $post) => $post->tags()->attach($tag));
    Post::factory()->create()->tags()->attach($tag);

    $this->getJson('/api/tags')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.slug', $tag->slug)
        ->assertJsonPath('data.0.posts_count', 2);
});

it('returns a JSON tag with its published post count', function () {
    $tag = Tag::factory()->create();
    Post::factory()->published()->create()->tags()->attach($tag);

    $this->getJson('/api/tags/'.$tag->id)
        ->assertOk()
        ->assertJsonStructure(['data' => ['id', 'name', 'slug', 'posts_count']])
        ->assertJsonPath('data.slug', $tag->slug)
        ->assertJsonPath('data.posts_count', 1);
});

it('returns a JSON 404 for an unknown tag', function () {
    $this->getJson('/api/tags/999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});

it('filters the published posts by tag slug', function () {
    $tag = Tag::factory()->create();
    $other = Tag::factory()->create();
    Post::factory()->published()->create(['title' => 'Avec le tag'])->tags()->attach($tag);
    Post::factory()->published()->create(['title' => 'Sans le tag'])->tags()->attach($other);

    $this->getJson('/api/posts?tag='.$tag->slug)
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.title', 'Avec le tag');
});

it('rejects an unknown tag slug in French', function () {
    $this->getJson('/api/posts?tag=inexistant')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['tag']);
});
