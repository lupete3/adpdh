<x-layouts.app>
<div class="d-flex flex-wrap justify-content-between gap-3 mb-4"><div><h1 class="h3">Faire un don</h1><p>Modifiez les coordonnées bancaires, les textes et les réponses aux questions des donateurs.</p></div><a class="btn btn-outline-primary align-self-start" href="{{ route('donation') }}">Voir la page publique</a></div>
@include('cms.work.feedback')
<form method="post" action="{{ route('admin.cms.donation.update') }}">
@csrf @method('PUT')
@foreach([
    'Coordonnées bancaires et contact' => ['bank', 'account_name', 'account_number', 'email', 'phone', 'email_subject'],
    'Présentation de la page' => ['page_title', 'eyebrow', 'heading', 'heading_accent', 'introduction', 'purpose_title', 'purpose_text', 'activities_label'],
    'Instructions de don' => ['bank_eyebrow', 'bank_title', 'bank_intro', 'bank_label', 'account_name_label', 'account_number_label', 'contact_text', 'contact_label', 'notice'],
    'Questions fréquentes' => ['faq_title', 'question_1', 'answer_1', 'question_2', 'answer_2', 'partnership_label', 'question_3', 'answer_3', 'impact_label'],
] as $heading => $keys)
@if($loop->index === 2)
<section class="card card-body mb-4"><h2 class="h5 mb-3">Image de la page</h2>
<p class="text-muted">Sans image choisie, l’illustration par défaut du site est affichée.</p>
<x-media-picker name="image_media_id" :value="old('image_media_id', $image?->id)" label="Image affichée à côté des coordonnées bancaires" :current-url="$image ? null : asset('adpdh/assets/workshop-640.webp')" />
<div class="mb-3"><label class="form-label" for="image_alt">Texte alternatif (description de l’image pour les lecteurs d’écran)</label><input id="image_alt" name="image_alt" class="form-control" value="{{ old('image_alt', $copy['image_alt']) }}" maxlength="255" required></div>
<div class="mb-3"><label class="form-label" for="image_caption">Légende sous l’image (laisser vide pour ne rien afficher)</label><input id="image_caption" name="image_caption" class="form-control" value="{{ old('image_caption', $copy['image_caption']) }}" maxlength="255"></div>
</section>
@endif
<section class="card card-body mb-4"><h2 class="h5 mb-3">{{ $heading }}</h2>
@foreach($keys as $key)<div class="mb-3"><label class="form-label" for="{{ $key }}">{{ $labels[$key] }}</label>
@if(in_array($key, ['introduction', 'purpose_text', 'bank_intro', 'contact_text', 'notice', 'answer_1', 'answer_2', 'answer_3']))
<textarea id="{{ $key }}" name="{{ $key }}" class="form-control" rows="3" maxlength="2000" required>{{ old($key, $copy[$key]) }}</textarea>
@else<input id="{{ $key }}" name="{{ $key }}" type="{{ $key === 'email' ? 'email' : 'text' }}" class="form-control" value="{{ old($key, $copy[$key]) }}" maxlength="{{ $key === 'account_number' ? 100 : ($key === 'phone' ? 60 : 2000) }}" required>@endif
</div>@endforeach
</section>@endforeach
<button class="btn btn-primary" type="submit">Enregistrer la page de don</button>
</form>
</x-layouts.app>
