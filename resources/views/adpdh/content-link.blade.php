
@if($item->href())
<a class="text-link" href="{{ $item->href() }}">{{ adpdh_label($item->link_label) ?: 'En savoir plus' }} <span aria-hidden="true"><x-icon name="arrow-right" /></span></a>
@endif

