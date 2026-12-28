<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;

// Flèches et pictogrammes qu'iOS remplace par des emojis ou une autre police.
const NON_PORTABLE_SYMBOLS = '/[\x{2190}-\x{21FF}\x{2600}-\x{27BF}\x{2B00}-\x{2BFF}\x{1F000}-\x{1FAFF}]/u';

test('views and static pages contain no unicode pictograms', function () {
    $files = collect([resource_path('views'), resource_path('adpdh'), public_path('adpdh')])
        ->flatMap(fn ($path) => \Illuminate\Support\Facades\File::allFiles($path))
        ->filter(fn ($file) => in_array($file->getExtension(), ['php', 'html', 'css', 'js']))
        ->filter(fn ($file) => preg_match(NON_PORTABLE_SYMBOLS, $file->getContents()))
        ->map->getRelativePathname()->values()->all();

    expect($files)->toBe([]);
});

test('arrows typed in admin labels are replaced by the svg icon', function () {
    expect(adpdh_label('Nous contacter ↗'))->toBe('Nous contacter')
        ->and(adpdh_label('← Retour'))->toBe('Retour')
        ->and(adpdh_label('Écouter à Goma'))->toBe('Écouter à Goma')
        ->and(adpdh_label(null))->toBe('');

    DB::table('settings')->updateOrInsert(['key' => 'adpdh.donation.contact_label'], ['value' => 'Écrivez-nous ↗']);
    $this->get(route('donation'))->assertOk()->assertSee('Écrivez-nous <svg', false)->assertDontSee('↗');
});

test('the icon component renders a decorative inline svg', function () {
    expect(Blade::render('<x-icon name="arrow-up-right" />'))->toContain('<svg')->toContain('aria-hidden="true"');
});
