<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $order = [
        'hero', 'chiffres-cles', 'organisation', 'activites', 'actualites', 'piliers',
        'impact', 'temoignages', 'partenariat', 'ressources', 'soutenir', 'contact',
    ];

    public function up(): void
    {
        $this->apply($this->order);
    }

    public function down(): void
    {
        $this->apply([
            'hero', 'chiffres-cles', 'organisation', 'piliers', 'activites', 'impact',
            'temoignages', 'partenariat', 'actualites', 'ressources', 'soutenir', 'contact',
        ]);
    }

    private function apply(array $order): void
    {
        $pageId = DB::table('cms_pages')->where('key', 'index')->value('id');
        if (! $pageId) {
            return;
        }
        foreach ($order as $position => $key) {
            DB::table('cms_sections')->where('cms_page_id', $pageId)->where('key', $key)->update(['sort_order' => $position]);
        }
    }
};
