@props(['name'])
{{-- Icônes SVG intégrées : contrairement aux flèches Unicode, iOS ne peut pas les remplacer par des emojis. --}}
@php($paths = [
    'arrow-up-right' => 'M7 17 17 7M8 7h9v9',
    'arrow-right' => 'M5 12h14M13 6l6 6-6 6',
    'arrow-left' => 'M19 12H5M11 6l-6 6 6 6',
    'arrow-up' => 'M12 19V5M6 11l6-6 6 6',
    'download' => 'M12 4v11M7 10l5 5 5-5M5 20h14',
    'menu' => 'M4 6h16M4 12h16M4 18h16',
    'phone' => 'M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z',
    'mail' => 'M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zM3 7l9 6 9-6',
])
<svg {{ $attributes->class(['icon', 'icon-'.$name]) }} width="1.15em" height="1.15em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-.2em;flex-shrink:0" aria-hidden="true" focusable="false"><path d="{{ $paths[$name] }}"/></svg>
