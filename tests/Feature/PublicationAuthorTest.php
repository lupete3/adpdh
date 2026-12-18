<?php

use App\Models\Post;
use App\Models\Project;
use App\Models\User;

beforeEach(function () { $this->withoutVite(); });

test('news and activities record who published them and show it publicly', function () {
    $this->actingAs(User::factory()->create(['is_admin' => true, 'name' => 'Marie Admin']));
    $this->get(route('admin.cms.news.create'))->assertOk()->assertSee('Publié par')->assertSee('value="Marie Admin"', false);

    $this->post(route('admin.cms.news.store'), ['title' => 'Nouvelle', 'excerpt' => 'Résumé', 'content' => '<p>Texte</p>', 'category' => 'Vie associative', 'status' => 'published', 'published_at' => now()->subDay()->format('Y-m-d H:i:s'), 'author_name' => 'Cellule <b>communication</b>'])->assertSessionHasNoErrors();
    $post = Post::firstOrFail();
    expect($post->author_name)->toBe('Cellule <b>communication</b>');
    $this->get(route('news.show', $post->slug))->assertOk()->assertSee('Par Cellule &lt;b&gt;communication&lt;/b&gt;', false);

    $this->post(route('admin.cms.activities.store'), ['title' => 'Atelier', 'description' => 'Résumé', 'content' => '<p>Texte</p>', 'activity_status' => 'ongoing', 'publication_state' => 'published', 'published_at' => now()->subDay()->format('Y-m-d H:i:s'), 'author_name' => 'Jean Terrain'])->assertSessionHasNoErrors();
    $activity = Project::whereNotNull('cms_key')->firstOrFail();
    expect($activity->author_name)->toBe('Jean Terrain');
    $this->get(route('activities.show', $activity->slug))->assertOk()->assertSee('Par Jean Terrain');
    $this->get(route('admin.cms.news.create'))->assertSee('<option value="Jean Terrain">', false);

    $this->post(route('admin.cms.activities.store'), ['title' => 'Sans auteur', 'description' => 'Résumé', 'activity_status' => 'ongoing', 'publication_state' => 'published', 'published_at' => now()->subDay()->format('Y-m-d H:i:s'), 'author_name' => ''])->assertSessionHasNoErrors();
    $anonymous = Project::where('title', 'Sans auteur')->firstOrFail();
    expect($anonymous->author_name)->toBeNull();
    $this->get(route('activities.show', $anonymous->slug))->assertOk()->assertDontSee('article-author', false);
});
