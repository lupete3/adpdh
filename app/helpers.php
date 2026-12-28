<?php

if (!function_exists('adpdh_url')) {
    function adpdh_url(string $path): string
    {
        if (preg_match('~^/?(?:adpdh/)?faire-un-don(?:\.html)?([?#].*)?$~D', $path, $match)) return route('donation').($match[1] ?? '');
        if (preg_match('~^/?(?:adpdh/)?contact(?:\.html)?([?#].*)?$~D', $path, $match)) return route('contact').($match[1] ?? '');
        if (preg_match('~^/?(?:adpdh/)?ressources(?:\.html)?([?#].*)?$~D', $path, $match)) return route('resources').($match[1] ?? '');
        if (preg_match('~^/?(?:adpdh/)?actualites(?:\.html)?([?#].*)?$~D', $path, $match)) return route('news').($match[1] ?? '');
        if (preg_match('~^/?(?:adpdh/)?devenir-partenaire(?:\.html)?([?#].*)?$~D', $path, $match)) return route('partnership').($match[1] ?? '');
        if (preg_match('~^/?(?:adpdh/)?devenir-partenaire(?:\.html)?([?#].*)?$~D', $path, $match)) return route('partnership').($match[1] ?? '');
        if (preg_match('~^/?(?:adpdh/)?impact(?:\.html)?([?#].*)?$~D', $path, $match)) return route('impact').($match[1] ?? '');
        if (preg_match('~^/?(?:adpdh/)?temoignages(?:\.html)?([?#].*)?$~D', $path, $match)) return route('success').($match[1] ?? '');
        if (preg_match('~^/?(?:adpdh/)?activites(?:\.html)?([?#].*)?$~D', $path, $match)) return route('activities').($match[1] ?? '');
        if (preg_match('~^/?(?:adpdh/)?activite-([a-z0-9-]+)\.html([?#].*)?$~D', $path, $match)) {
            $activity = \App\Models\Project::forCms()->where('cms_key', $match[1])->first();
            if ($activity) return route('activities.show', $activity->slug).($match[2] ?? '');
        }
        if (preg_match('~^/?(?:adpdh/)?que-faisons-nous(?:\.html)?([?#].*)?$~D', $path, $match)) {
            return route('work').($match[1] ?? '');
        }
        if (preg_match('~^(?:/?(?:adpdh/)?)?qui-sommes-nous(?:\.html)?([?#].*)?$~D', $path, $match)) {
            return route('organization').($match[1] ?? '');
        }
        if (preg_match('~^[a-z0-9-]+\.html(?:[?#].*)?$~D', $path)) return asset('adpdh/'.$path);
        return $path;
    }
}

if (!function_exists('adpdh_label')) {
    /**
     * Libellé saisi dans l'admin, sans flèche Unicode au début ni à la fin :
     * iOS peut l'afficher en emoji, et la vue ajoute déjà l'icône SVG.
     */
    function adpdh_label(?string $label): string
    {
        return preg_replace('/^[\s\x{2190}-\x{21FF}\x{27A1}\x{2B05}-\x{2B07}\x{FE0E}\x{FE0F}]+|[\s\x{2190}-\x{21FF}\x{27A1}\x{2B05}-\x{2B07}\x{FE0E}\x{FE0F}]+$/u', '', $label ?? '') ?? (string) $label;
    }
}

if (!function_exists('media_url')) {
    /**
     * Resolve a media path to a public URL.
     *
     * - Paths starting with 'http' or '//' → returned as-is.
     * - Paths starting with 'flexbiz/' or any other public/ sub-path → asset($path).
     * - Everything else → asset('storage/' . $path) for Laravel storage.
     */
    function media_url(?string $path): string
    {
        if (empty($path)) {
            return asset('flexbiz/assets/img/placeholder.webp');
        }

        // Absolute URLs
        if (str_starts_with($path, 'http') || str_starts_with($path, '//')) {
            return $path;
        }

        $path = ltrim($path, '/');

        if (str_starts_with($path, 'storage/')) {
            return asset($path);
        }

        // Public directory assets (FlexBiz template files, etc.)
        if (
            str_starts_with($path, 'flexbiz/') ||
            str_starts_with($path, 'adpdh/') ||
            str_starts_with($path, 'assets/') ||
            str_starts_with($path, 'images/') ||
            str_starts_with($path, 'template/')
        ) {
            return asset($path);
        }

        // Laravel storage (uploaded files)
        return asset('storage/' . $path);
    }
}
