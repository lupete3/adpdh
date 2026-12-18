<?php

use App\Models\{Post, User};

test('old template pages redirect permanently to the ADPDH pages', function () {
    $this->get('/about')->assertRedirect(route('organization'))->assertStatus(301);
    $this->get('/features')->assertRedirect(route('work'))->assertStatus(301);
    $this->get('/achievements')->assertRedirect(route('success'))->assertStatus(301);
    $this->get('/achievements/12')->assertRedirect(route('success'))->assertStatus(301);
    $this->get('/team')->assertRedirect(route('organization').'#equipe')->assertStatus(301);
    $this->get('/blog')->assertRedirect(route('news'))->assertStatus(301);
    $this->get('/careers')->assertRedirect(route('contact'))->assertStatus(301);
    $this->get('/blog/999999')->assertNotFound();
});

test('old article links lead to the published news article', function () {
    $post = Post::create(['title' => 'Formation', 'content' => 'Texte', 'user_id' => User::factory()->create()->id, 'status' => 'published', 'published_at' => now()->subDay(), 'category' => 'Test', 'slug' => 'formation-test', 'cms_key' => 'actualite-test', 'is_demo' => false]);
    $this->get('/blog/'.$post->id)->assertRedirect(route('news.show', $post->slug))->assertStatus(301);
});
