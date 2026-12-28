@if($paginator->hasPages())
<nav class="activity-pagination" aria-label="Pagination des activités">
@if($paginator->onFirstPage())<span aria-disabled="true"><x-icon name="arrow-left" /> Précédent</span>@else<a href="{{ $paginator->previousPageUrl() }}" rel="prev"><x-icon name="arrow-left" /> Précédent</a>@endif
<span aria-current="page">Page {{ $paginator->currentPage() }} sur {{ $paginator->lastPage() }}</span>
@if($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next">Suivant <x-icon name="arrow-right" /></a>@else<span aria-disabled="true">Suivant <x-icon name="arrow-right" /></span>@endif
</nav>
@endif
