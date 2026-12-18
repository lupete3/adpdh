@php
    $authorSuggestions = \App\Models\User::orderBy('name')->pluck('name')
        ->merge(\App\Models\Post::whereNotNull('author_name')->distinct()->pluck('author_name'))
        ->merge(\App\Models\Project::whereNotNull('author_name')->distinct()->pluck('author_name'))
        ->filter()->unique()->sort()->values();
@endphp
<label class="form-label" for="author_name">Publié par</label>
<input class="form-control" id="author_name" name="author_name" value="{{ old('author_name', $record->exists ? $record->author_name : auth()->user()?->name) }}" maxlength="120" list="author-suggestions" autocomplete="off" aria-describedby="author-help">
<datalist id="author-suggestions">@foreach($authorSuggestions as $name)<option value="{{ $name }}">@endforeach</datalist>
<small id="author-help" class="d-block text-muted mb-3">Nom de l’auteur ou du service affiché sur l’article (ex. Cellule communication). Choisissez dans la liste ou saisissez un autre nom ; laissez vide pour ne rien afficher.</small>
