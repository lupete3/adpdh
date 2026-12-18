<?php

use App\Models\MediaAsset;
use App\Support\ActivityHtml;
use Illuminate\Support\Facades\Storage;

test('alignment, indentation, colours and level-four headings survive cleaning', function () {
    $html = '<h4 class="ql-align-center">Titre</h4><p class="ql-align-justify ql-indent-2 evil">Texte <span style="color: rgb(23, 56, 95); background: url(x)">bleu</span> <span style="color: red">rouge</span> <s>barré</s></p>';
    $clean = ActivityHtml::clean($html);

    expect($clean)->toBe('<h4 class="ql-align-center">Titre</h4><p class="ql-align-justify ql-indent-2">Texte <span style="color: rgb(23,56,95)">bleu</span> rouge <s>barré</s></p>');
    expect(ActivityHtml::clean($clean))->toBe($clean);
});

test('only publishable media library images are kept in the text', function () {
    Storage::fake('public');
    Storage::disk('public')->put('media/photo.jpg', 'jpg');
    MediaAsset::create(['key' => 'media/photo.jpg', 'name' => 'photo.jpg', 'kind' => 'image', 'disk' => 'public', 'path' => 'media/photo.jpg', 'visibility' => 'public', 'mime_type' => 'image/jpeg', 'alt' => 'Atelier', 'width' => 800, 'height' => 600, 'publication_allowed' => true, 'is_demo' => false]);
    Storage::disk('public')->put('media/private.jpg', 'jpg');
    MediaAsset::create(['key' => 'media/private.jpg', 'name' => 'private.jpg', 'kind' => 'image', 'disk' => 'public', 'path' => 'media/private.jpg', 'visibility' => 'private', 'mime_type' => 'image/jpeg', 'publication_allowed' => true, 'is_demo' => false]);
    $url = Storage::disk('public')->url('media/photo.jpg');

    $clean = ActivityHtml::clean('<p class="ql-align-center"><img src="'.$url.'" onerror="alert(1)"><img src="https://evil.test/x.jpg"><img src="'.Storage::disk('public')->url('media/private.jpg').'"><img src="javascript:alert(1)"></p>');

    expect($clean)->toBe('<p class="ql-align-center"><img src="'.$url.'" alt="Atelier" width="800" height="600" loading="lazy"></p>');
    expect(ActivityHtml::clean($clean))->toBe($clean);
});
