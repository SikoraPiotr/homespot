<?php

declare(strict_types=1);

function active_nav(string $href, string $path): bool
{
    return $path === $href || str_starts_with($path, $href . '/');
}

function social_glyph(string $id): string
{
    if ($id === 'instagram') {
        return '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5" stroke="currentColor" stroke-width="1.6"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="1.6"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg>';
    }
    if ($id === 'facebook') {
        return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 9h3V6h-3c-1.7 0-3 1.3-3 3v2H9v3h2v7h3v-7h2.6L17 11h-3V9z"/></svg>';
    }

    return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.5 9.5A2 2 0 1 1 6.5 5.5 2 2 0 0 1 6.5 9.5zM4.8 11h3.4v8H4.8v-8zM13.2 11h3.2v1.1c.5-.8 1.6-1.4 3-1.4 3.1 0 3.8 2 3.8 4.7V19h-3.4v-3.4c0-1.3 0-3-1.9-3s-2.1 1.4-2.1 2.9V19h-3.4v-8h.8z"/></svg>';
}

function social_list(array $items, string $class): string
{
    $html = '<ul class="' . e($class) . '">';
    foreach ($items as $item) {
        $html .= '<li><a class="icon-link" href="' . e($item['href'] ?? '#') . '" target="_blank" rel="noreferrer noopener" aria-label="' . e($item['label'] ?? 'Social') . '"><span class="icon-link__glyph" aria-hidden="true">' . social_glyph((string) ($item['id'] ?? '')) . '</span></a></li>';
    }
    return $html . '</ul>';
}

function process_glyph(string $name): string
{
    $stroke = 'viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';
    return match ($name) {
        'needs' => '<svg ' . $stroke . '><path d="M8 18.5 4.8 21v-4.2A7 7 0 1 1 14.2 5.2"/><path d="M10.5 16.2h.2A6 6 0 0 0 20 11V8.2L16.8 10"/></svg>',
        'goals' => '<svg ' . $stroke . '><circle cx="12" cy="12" r="7.2"/><circle cx="12" cy="12" r="3.4"/><circle cx="12" cy="12" r="1" fill="currentColor" stroke="none"/></svg>',
        'strategy' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M5.2 20.6h13.6v-1.7H5.2v1.7Zm2-2.8h8.2l-.6-1.8c1.5-.7 2.5-2.2 2.5-3.9 0-1.5-.7-2.7-1.8-3.4l1.4-3.1c.3-.7-.1-1.5-.8-1.8-.6-.3-1.3 0-1.6.6L13 6.2c-.7-.4-1.5-.6-2.3-.6-1.7 0-3 .9-3.6 2.2l-1.5-.7c-.7-.3-1.5.1-1.7.8-.2.5 0 1.1.3 1.4l1.6 2.1c-.9.7-1.5 1.8-1.5 3 0 1.7 1.1 3.1 2.6 3.6l-.2 1.2h.5Z"/></svg>',
        'delivery' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" fill-rule="evenodd" d="M10.1 2.2h3.8l.5 2.2c.7.3 1.3.7 1.8 1.2l2.1-.7 2.2 2.2-.7 2.1c.5.5.9 1.1 1.2 1.8l2.2.5v3.8l-2.2.5c-.3.7-.7 1.3-1.2 1.8l.7 2.1-2.2 2.2-2.1-.7c-.5.5-1.1.9-1.8 1.2l-.5 2.2h-3.8l-.5-2.2a6 6 0 0 1-1.8-1.2l-2.1.7-2.2-2.2.7-2.1a6 6 0 0 1-1.2-1.8l-2.2-.5V9.3l2.2-.5c.3-.7.7-1.3 1.2-1.8l-.7-2.1 2.2-2.2 2.1.7c.5-.5 1.1-.9 1.8-1.2l.5-2.2Zm1.9 6.1a3.7 3.7 0 1 0 .1 7.4 3.7 3.7 0 0 0-.1-7.4Z"/></svg>',
        'negotiation' => '<svg ' . $stroke . '><path d="M3.5 11.2c1.6-.8 3.2-.2 4.2 1.4"/><path d="M7.2 9.4c.8-1.5 2.4-1.8 3.4-.4l1.2 1.6"/><path d="M20.5 11.2c-1.6-.8-3.2-.2-4.2 1.4"/><path d="M16.8 9.4c-.8-1.5-2.4-1.8-3.4-.4L12.2 10.6"/><path d="M8.4 13.6h7.2"/><path d="M8.8 15.4c1 1.5 2.2 2.4 3.2 2.8 1-.4 2.2-1.3 3.2-2.8"/></svg>',
        'formalities' => '<svg ' . $stroke . '><path d="M7.2 3.4h6.4L18 7.6V20a1.2 1.2 0 0 1-1.2 1.2H7.2A1.2 1.2 0 0 1 6 20V4.6a1.2 1.2 0 0 1 1.2-1.2Z"/><path d="M13.4 3.5V8H18"/><path d="m9 14.2 1.8 1.8L15 11.6"/></svg>',
        'success' => '<svg ' . $stroke . '><path d="M7 4h10v5.2a5 5 0 0 1-10 0V4Z"/><path d="M7 6.2H4.8a2.4 2.4 0 0 0 2.4 3.2"/><path d="M17 6.2h2.2a2.4 2.4 0 0 1-2.4 3.2"/><path d="M12 14.2V16"/><path d="M9.2 20.4h5.6"/><path d="M10 16h4l.6 4.4h-5.2L10 16Z"/></svg>',
        default => '<svg ' . $stroke . '><path d="M8 3.6h2.2a1 1 0 0 1 1 .8l.4 1.8-1.5.7a8.6 8.6 0 0 0 4 4l.7-1.5 1.8.4a1 1 0 0 1 .8 1V13a1.4 1.4 0 0 1-1.5 1.4A12.4 12.4 0 0 1 6.5 5.1 1.4 1.4 0 0 1 8 3.6Z"/></svg>',
    };
}

function img(string $src, string $alt, string $class = ''): string
{
    $classAttr = $class !== '' ? ' class="' . e($class) . '"' : '';
    return '<img' . $classAttr . ' src="' . e($src) . '" alt="' . e($alt) . '" loading="lazy" decoding="async">';
}

function layout(array $content, string $path, string $title, string $description, string $body, bool $home): void
{
    $headerClass = 'site-header' . ($home ? '' : ' is-solid');
    $nav = '';
    $drawer = '';
    foreach ($content['navigation'] ?? [] as $item) {
        $href = (string) ($item['href'] ?? '/');
        $active = active_nav($href, $path);
        $current = $active ? ' aria-current="page"' : '';
        $nav .= '<a class="site-header__link' . ($active ? ' is-active' : '') . '" href="' . e($href) . '"' . $current . '>' . e($item['label'] ?? '') . '</a>';
        $drawer .= '<a class="site-header__drawer-link' . ($active ? ' is-active' : '') . '" href="' . e($href) . '"' . $current . '>' . e($item['label'] ?? '') . '</a>';
    }

    $year = date('Y');
    echo '<!DOCTYPE html><html lang="pl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($title) . '</title><meta name="description" content="' . e($description) . '">';
    echo '<link rel="icon" href="/favicon.ico">';
    echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
    echo '<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@500;600&family=Manrope:wght@400;500;600&family=Outfit:wght@500;600&display=swap" rel="stylesheet">';
    echo '<link rel="stylesheet" href="/assets/site.css?v=20261205c">';
    echo '<style>:root{--font-display:"Outfit","Helvetica Neue",Arial,sans-serif;--font-body:"Manrope","Helvetica Neue",Arial,sans-serif;--font-script:"Caveat",cursive}</style>';
    echo '</head><body data-home="' . ($home ? '1' : '0') . '"><div class="page">';
    echo '<a class="skip-link" href="#main">Przejdź do treści</a>';
    echo '<div class="ambient" aria-hidden="true"><div class="ambient__grid"></div><div class="ambient__beam ambient__beam--1"></div><div class="ambient__beam ambient__beam--2"></div><div class="ambient__orb ambient__orb--b"></div><div class="ambient__orb ambient__orb--c"></div></div>';
    echo '<header class="' . $headerClass . '"><div class="site-header__inner">';
    echo '<a class="site-header__brand" href="/" aria-label="Homespot Nieruchomości, strona startowa"><img class="site-header__logo" src="/brand/logotyp-white-flat.svg" alt="" width="768" height="215"></a>';
    echo '<nav class="site-header__nav" aria-label="Główne">' . $nav . '</nav>';
    echo '<div class="site-header__actions">' . social_list($content['social'] ?? [], 'site-header__social');
    echo '<a class="icon-link" href="/kontakt" aria-label="Przejdź do kontaktu"><span class="icon-link__glyph" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none"><path d="M4 7.5 12 13l8-5.5M5.5 19h13A1.5 1.5 0 0 0 20 17.5v-11A1.5 1.5 0 0 0 18.5 5h-13A1.5 1.5 0 0 0 4 6.5v11A1.5 1.5 0 0 0 5.5 19Z" stroke="currentColor" stroke-width="1.6"/></svg></span></a>';
    echo '<button class="site-header__menu-btn" type="button" aria-expanded="false" aria-controls="mobile-nav"><span class="sr-only">Otwórz menu</span><span class="site-header__menu-icon" aria-hidden="true"><span></span><span></span><span></span></span></button>';
    echo '</div></div></header>';
    echo '<div id="mobile-nav" class="site-header__drawer" aria-hidden="true"><nav aria-label="Mobilne">' . $drawer . '</nav></div>';
    echo '<main class="page__main" id="main">' . $body . '</main>';
    echo '<footer class="site-footer"><div class="site-footer__inner"><div class="site-footer__brand-block">';
    echo '<a class="site-footer__brand-link" href="/" aria-label="Homespot Nieruchomości, strona startowa"><img class="site-footer__mark" src="/brand/logo-mark-cyan.svg" alt="" width="40" height="40"><img class="site-footer__logotyp" src="/brand/logotyp-white-flat.svg" alt="" width="768" height="215"></a>';
    echo '<p class="site-footer__copy">© ' . e($year) . ' Homespot Nieruchomości</p>';
    echo '<p class="site-footer__credit">made by <a href="https://pscoders.pl" target="_blank" rel="noreferrer">PS Coders</a></p>';
    echo '</div><div class="site-footer__aside">' . social_list($content['social'] ?? [], 'site-footer__social');
    $maps = (string) ($content['contact']['mapsUrl'] ?? '#');
    echo '<p class="site-footer__copy"><a class="site-footer__maps" href="' . e($maps) . '" target="_blank" rel="noreferrer">Grochowska 63, 60-339 Poznań</a></p>';
    echo '</div></div></footer></div><script src="/assets/site.js"></script></body></html>';
}

function title_with_break(string $title, int $breakAfter = 0): string
{
    if ($breakAfter < 1) {
        return e($title);
    }
    $words = preg_split('/\s+/u', trim($title)) ?: [];
    if (count($words) <= $breakAfter) {
        return e($title);
    }
    $first = e(implode("\u{00A0}", array_slice($words, 0, $breakAfter)));
    $rest = e(implode("\u{00A0}", array_slice($words, $breakAfter)));
    return '<span class="page-hero__title-segment">' . $first . '</span> <span class="page-hero__title-segment">' . $rest . '</span>';
}

function script_lead_html(string $lead): string
{
    $compact = preg_replace('/\s+/u', "\u{00A0}", trim($lead)) ?? $lead;
    return e($compact);
}

function page_hero(string $eyebrow, string $title, string $image, string $alt, string $lead = '', bool $script = false, bool $team = false, int $titleBreakAfter = 0): string
{
    $leadHtml = '';
    if ($lead !== '') {
        $leadBody = $script ? script_lead_html($lead) : e($lead);
        $leadHtml = '<p class="page-hero__lead' . ($script ? ' page-hero__lead--script' : '') . '">' . $leadBody . '</p>';
    }
    return '<section class="page-hero' . ($team ? ' page-hero--team' : '') . '" aria-labelledby="page-hero-title"><div class="page-hero__media" aria-hidden="true">' . img($image, '') . '</div><div class="page-hero__veil" aria-hidden="true"></div><div class="page-hero__content"><p class="page-hero__eyebrow">' . e($eyebrow) . '</p><h1 class="page-hero__title" id="page-hero-title">' . title_with_break($title, $titleBreakAfter) . '</h1>' . $leadHtml . '</div><span class="sr-only">' . e($alt) . '</span></section>';
}

function render_public(string $path): void
{
    $content = site_content();
    $meta = $content['meta'] ?? [];
    $description = (string) ($meta['description'] ?? '');

    if ($path === '/') {
        layout($content, $path, (string) ($meta['title'] ?? 'Homespot'), $description, home_body($content), true);
        return;
    }

    $pages = [
        '/o-nas' => 'about',
        '/uslugi' => 'services',
        '/oferty' => 'offers',
        '/opinie' => 'reviews',
        '/zespol' => 'team',
        '/kontakt' => 'contact',
    ];

    if (!isset($pages[$path])) {
        http_response_code(404);
        layout($content, $path, 'Nie znaleziono | Homespot', $description, '<section class="section"><div class="section__inner"><h1>Nie znaleziono strony</h1></div></section>', false);
        return;
    }

    $key = $pages[$path];
    $section = $content[$key] ?? [];
    $title = (string) ($section['title'] ?? 'Homespot') . ' | Homespot Nieruchomości';
    $body = match ($key) {
        'about' => page_hero((string) $section['eyebrow'], (string) $section['title'], (string) $section['pageHeroImage'], (string) $section['pageHeroAlt'], (string) $section['lead'], true) . about_body($section),
        'services' => page_hero((string) $section['eyebrow'], (string) $section['title'], (string) $section['pageHeroImage'], (string) $section['pageHeroAlt'], (string) $section['lead'], true) . services_body($section),
        'offers' => page_hero((string) $section['eyebrow'], (string) $section['title'], (string) $section['pageHeroImage'], (string) $section['pageHeroAlt'], (string) $section['description'], true, false, 2) . offers_body($section),
        'reviews' => page_hero((string) $section['eyebrow'], (string) $section['title'], (string) $section['pageHeroImage'], (string) $section['pageHeroAlt'], (string) $section['lead'], true, false, 3) . reviews_body($section),
        'team' => page_hero((string) $section['eyebrow'], (string) $section['title'], (string) $section['pageHeroImage'], (string) $section['pageHeroAlt'], (string) $section['intro'], true, true) . team_body($section),
        'contact' => page_hero((string) $section['eyebrow'], (string) $section['title'], (string) $section['pageHeroImage'], (string) $section['pageHeroAlt']) . contact_body($section, $_GET['sent'] ?? null, $_GET['error'] ?? null),
    };
    layout($content, $path, $title, $description, $body, false);
}

function home_body(array $content): string
{
    $hero = $content['hero'] ?? [];
    $intro = $content['home']['intro'] ?? [];
    $process = $content['home']['process'] ?? [];
    $html = '<section class="hero" id="start" aria-labelledby="hero-slogan"><div class="hero__media" aria-hidden="true">' . img((string) ($hero['backgroundImage'] ?? ''), '') . '</div><div class="hero__veil" aria-hidden="true"></div><div class="hero__sheen" aria-hidden="true"></div><div class="hero__particles" aria-hidden="true"><span class="hero__particle"></span><span class="hero__particle"></span><span class="hero__particle"></span><span class="hero__particle"></span><span class="hero__particle"></span><span class="hero__particle"></span></div>';
    $html .= '<div class="hero__content"><div><p class="hero__brand-line">Homespot Nieruchomości</p><h1 class="hero__slogan" id="hero-slogan"><span>' . e($hero['slogan'] ?? '') . '</span></h1><div class="hero__actions"><a class="button button--primary" href="/oferty">Zobacz oferty</a><a class="button button--ghost" href="/kontakt">Napisz do nas</a></div></div>';
    $html .= '<div class="hero__social"><p class="hero__social-heading">' . e($hero['socialHeading'] ?? '') . '</p>' . social_list($content['social'] ?? [], 'hero__social-list') . '</div></div>';
    $html .= '<a class="hero__scroll" href="#home-intro" aria-label="Przewiń do wprowadzenia"><span>Przewiń</span><span class="hero__scroll-line" aria-hidden="true"></span></a><span class="sr-only">' . e($hero['backgroundAlt'] ?? '') . '</span></section>';

    $paragraphs = '';
    foreach ($intro['paragraphs'] ?? [] as $paragraph) {
        $paragraphs .= '<p>' . e($paragraph) . '</p>';
    }
    $html .= '<section class="section section--fog" id="home-intro" aria-labelledby="home-intro-title"><div class="section__inner home-intro"><div class="reveal"><p class="home-intro__eyebrow">' . e($intro['eyebrow'] ?? '') . '</p><h2 class="home-intro__title" id="home-intro-title">' . e($intro['title'] ?? '') . '</h2></div><div class="reveal reveal--delay-2"><div class="home-intro__copy">' . $paragraphs . '</div><a class="button button--primary" href="' . e($intro['ctaHref'] ?? '/o-nas') . '">' . e($intro['ctaLabel'] ?? 'Dalej') . '</a></div></div></section>';

    $steps = '';
    foreach ($process['steps'] ?? [] as $index => $step) {
        $final = $index === count($process['steps']) - 1;
        $steps .= '<li class="process__step' . ($final ? ' process__step--final' : '') . '"><span class="process__icon' . ($final ? ' process__icon--final' : '') . '">' . process_glyph((string) ($step['id'] ?? '')) . '</span><div class="process__copy"><span class="process__index">' . e(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)) . '</span><h3 class="process__step-title">' . e($step['title'] ?? '') . '</h3><p class="process__step-text">' . e($step['text'] ?? '') . '</p></div><span class="process__dot" aria-hidden="true"></span></li>';
    }
    $html .= '<section class="section section--deep process" aria-labelledby="process-title"><div class="section__inner process__layout"><div class="reveal"><p class="process__eyebrow">' . e($process['eyebrow'] ?? '') . '</p><h2 class="process__title" id="process-title">' . e($process['title'] ?? '') . '</h2></div><div class="process__board"><ol class="process__list">' . $steps . '</ol><svg class="process__track" aria-hidden="true"></svg></div></div></section>';

    $tiles = '';
    foreach ($content['home']['tiles'] ?? [] as $tile) {
        $tiles .= '<li class="reveal"><a class="home-tiles__card" href="' . e($tile['href'] ?? '#') . '"><span class="home-tiles__media" aria-hidden="true">' . img((string) ($tile['imageSrc'] ?? ''), '') . '</span><span class="home-tiles__veil" aria-hidden="true"></span><span class="home-tiles__body"><span class="home-tiles__title">' . e($tile['title'] ?? '') . '</span><span class="home-tiles__desc">' . e($tile['description'] ?? '') . '</span><span class="home-tiles__cta">Przejdź dalej</span></span><span class="sr-only">' . e($tile['imageAlt'] ?? '') . '</span></a></li>';
    }
    $html .= '<section class="section section--lux" aria-labelledby="home-tiles-title"><div class="section__inner"><div class="reveal"><h2 class="home-tiles__heading" id="home-tiles-title">Odkryj Homespot</h2></div><ul class="home-tiles__grid">' . $tiles . '</ul></div></section>';
    return $html;
}

function about_body(array $about): string
{
    $html = '<div class="about-story">';
    foreach ($about['sections'] ?? [] as $index => $section) {
        $reverse = $index % 2 === 1 ? ' about-story__block--reverse' : '';
        $paragraphs = '';
        foreach ($section['paragraphs'] ?? [] as $paragraph) {
            $paragraphs .= '<p>' . e($paragraph) . '</p>';
        }
        $highlight = '';
        if (!empty($section['highlight'])) {
            $highlight = '<p class="about-story__highlight"><span>' . e($section['highlight']) . '</span>';
            if (!empty($section['highlightLabel'])) {
                $highlight .= '<span class="about-story__highlight-label">' . e($section['highlightLabel']) . '</span>';
            }
            $highlight .= '</p>';
        }
        $html .= '<section class="section section--fog about-story__block' . $reverse . '"><div class="section__inner about-story__grid"><div class="reveal"><div class="about-story__copy"><p class="about-story__eyebrow">' . e($section['eyebrow'] ?? '') . '</p><h2 class="about-story__title">' . e($section['title'] ?? '') . '</h2><div class="about-story__text">' . $paragraphs . '</div>' . $highlight . '</div></div><div class="reveal reveal--delay-2"><figure class="about-story__figure"><div class="about-story__figure-frame">' . img((string) ($section['imageSrc'] ?? ''), (string) ($section['imageAlt'] ?? '')) . '</div></figure></div></div></section>';
    }
    $html .= '<section class="section section--deep about-story__closing" aria-label="Podsumowanie"><div class="section__inner"><div class="reveal"><div class="about-story__closing-box"><p class="about-story__closing-title">' . e($about['closingTitle'] ?? '') . '</p><p class="about-story__closing-text">' . e($about['closingText'] ?? '') . '</p></div></div></div></section></div>';
    return $html;
}

function services_body(array $services): string
{
    $cards = '';
    foreach ($services['items'] ?? [] as $item) {
        $media = !empty($item['imageSrc']) ? '<div class="flip-card__media">' . img((string) $item['imageSrc'], '') . '</div>' : '';
        $cards .= '<article class="flip-card flip-card--service flip-card--service-photo"><button type="button" class="flip-card__toggle" aria-pressed="false"><span class="sr-only">Pokaż tył karty: ' . e($item['title'] ?? '') . '</span></button><div class="flip-card__inner"><div class="flip-card__face flip-card__face--front">' . $media . '<div class="flip-card__overlay flip-card__overlay--service-center"><h3 class="flip-card__title">' . e($item['title'] ?? '') . '</h3><p class="flip-card__subtitle">' . e($item['subtitle'] ?? '') . '</p></div><p class="flip-card__hint">Dotknij kartę, aby zobaczyć więcej</p></div><div class="flip-card__face flip-card__face--back"><p class="flip-card__text">' . e($item['description'] ?? '') . '</p></div></div></article>';
    }
    return '<section class="section section--lux"><div class="section__inner"><div class="services__grid">' . $cards . '</div></div></section>';
}

function offers_body(array $offers): string
{
    $cards = '';
    foreach ($offers['items'] ?? [] as $item) {
        $href = (string) ($item['href'] ?? '');
        if (!str_starts_with($href, 'https://')) {
            continue;
        }
        $cards .= '<li><a class="offer-card" href="' . e($href) . '" target="_blank" rel="noreferrer noopener"><span class="offer-card__media">' . img((string) ($item['imageSrc'] ?? ''), '') . '</span><span class="offer-card__title">' . e($item['title'] ?? '') . '</span><span class="sr-only">' . e($item['imageAlt'] ?? '') . '. Otwiera się w nowej karcie.</span></a></li>';
    }
    return '<section class="section section--deep section--lux"><div class="section__inner"><ul class="offer-board">' . $cards . '</ul><div class="reveal"><div class="offers__panel"><div><h2 class="sr-only">Portal ofert</h2><p class="offers__description offers__description--compact"><strong>Przejście otworzy portal z aktualną bazą nieruchomości naszego biura.</strong></p></div><a class="button button--primary" href="' . e($offers['ctaHref'] ?? '#') . '" target="_blank" rel="noreferrer noopener">' . e($offers['ctaLabel'] ?? 'Zobacz oferty') . '</a></div></div></div></section>';
}

function reviews_body(array $reviews): string
{
    $items = $reviews['items'] ?? [];
    if ($items === []) {
        return '<section class="section section--fog"><div class="section__inner"><p class="reviews__empty">Wkrótce pojawią się tu opinie klientów.</p></div></section>';
    }
    $cards = '';
    foreach ($items as $review) {
        $rating = max(0, min(5, (int) ($review['rating'] ?? 5)));
        $cards .= '<div class="reviews__item"><figure class="review-card"><blockquote class="review-card__quote"><p>' . e($review['quote'] ?? '') . '</p></blockquote><figcaption class="review-card__meta"><span class="review-card__stars" aria-hidden="true">' . str_repeat('★', $rating) . str_repeat('☆', 5 - $rating) . '</span><span class="sr-only">Ocena ' . $rating . ' na 5</span><span class="review-card__author">' . e($review['author'] ?? '') . '</span></figcaption></figure></div>';
    }
    $total = count($items);
    return '<section class="section section--fog" aria-label="Lista opinii"><div class="section__inner"><div class="reviews__carousel"><div class="reviews__toolbar"><p class="reviews__count">1-' . min(1, $total) . ' z ' . $total . '</p><div class="reviews__controls"><button class="button button--ghost" type="button" data-reviews="prev" aria-label="Poprzednie opinie">←</button><button class="button button--ghost" type="button" data-reviews="next" aria-label="Następne opinie">→</button></div></div><div class="reviews__viewport" style="--reviews-visible:1;--reviews-gap:16px;--reviews-index:0"><div class="reviews__track">' . $cards . '</div></div></div></div></section>';
}

function team_body(array $team): string
{
    $cards = '';
    foreach ($team['members'] ?? [] as $member) {
        $licenseText = !empty($member['license']) ? e((string) $member['license']) : '&nbsp;';
        $license = '<p class="flip-card__license">' . $licenseText . '</p>';
        $phone = preg_replace('/\s+/', '', (string) ($member['phone'] ?? '')) ?? '';
        $cards .= '<article class="flip-card flip-card--team"><button type="button" class="flip-card__toggle" aria-pressed="false"><span class="sr-only">Pokaż tył karty: ' . e($member['name'] ?? '') . '</span></button><div class="flip-card__inner"><div class="flip-card__face flip-card__face--front"><div class="flip-card__media">' . img((string) ($member['imageSrc'] ?? ''), (string) ($member['imageAlt'] ?? '')) . '</div><div class="flip-card__overlay"><h3 class="flip-card__title">' . e($member['name'] ?? '') . '</h3><p class="flip-card__subtitle">' . e($member['role'] ?? '') . '</p>' . $license . '</div></div><div class="flip-card__face flip-card__face--back"><div class="flip-card__meta"><h3 class="flip-card__title">' . e($member['name'] ?? '') . '</h3>' . $license . '<a href="mailto:' . e($member['email'] ?? '') . '">' . e($member['email'] ?? '') . '</a><a href="tel:' . e($phone) . '">' . e($member['phone'] ?? '') . '</a></div></div></div></article>';
    }
    return '<section class="section section--fog section--lux"><div class="section__inner"><div class="team__grid">' . $cards . '</div><p class="team__join">' . e($team['joinText'] ?? '') . ' <a class="team__join-link" href="mailto:' . e($team['joinEmail'] ?? '') . '">' . e($team['joinLinkLabel'] ?? '') . '</a></p></div></section>';
}

function contact_body(array $contact, mixed $sent, mixed $error): string
{
    $lines = '';
    foreach ($contact['addressLines'] ?? [] as $line) {
        $lines .= e($line) . '<br>';
    }
    $status = $sent ? '<p class="contact__status" role="status">' . e($contact['formSuccess'] ?? 'Wiadomość wysłana.') . '</p>' : '';
    $alert = is_string($error) && $error !== '' ? '<p class="field__error" role="alert">' . e($error) . '</p>' : '';
    $map = (string) ($contact['mapsEmbedUrl'] ?? '');
    if (!str_starts_with($map, 'https://www.google.com/maps')) {
        $map = '';
    }
    $html = '<section class="section section--lux" aria-labelledby="contact-details-heading"><div class="section__inner contact__layout"><div class="reveal"><div class="contact__details"><h2 class="contact__aside-title" id="contact-details-heading">' . e($contact['officeTitle'] ?? '') . '</h2><address class="contact__address"><a class="contact__maps-link" href="' . e($contact['mapsUrl'] ?? '#') . '" target="_blank" rel="noreferrer">' . $lines . '</a></address><a class="contact__email" href="mailto:' . e($contact['email'] ?? '') . '">' . e($contact['email'] ?? '') . '</a></div></div>';
    $html .= '<div class="reveal reveal--delay-2"><form class="contact__form" method="post" action="/kontakt"><div class="field"><label class="field__label" for="contact-name">Imię i nazwisko</label><input class="field__control" id="contact-name" name="name" autocomplete="name" required></div><div class="field"><label class="field__label" for="contact-email">E-mail</label><input class="field__control" id="contact-email" name="email" type="email" autocomplete="email" required></div><div class="field"><label class="field__label" for="contact-phone">Telefon</label><input class="field__control" id="contact-phone" name="phone" type="tel" autocomplete="tel"></div><div class="field"><label class="field__label" for="contact-message">Wiadomość</label><textarea class="field__control field__control--area" id="contact-message" name="message" required></textarea></div>' . $alert . $status . '<button class="button button--primary" type="submit">Wyślij wiadomość</button></form></div></div>';
    if ($map !== '') {
        $html .= '<div class="section__inner contact__map-wrap"><iframe class="contact__map" title="Mapa biura Homespot Nieruchomości" src="' . e($map) . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>';
    }
    return $html . '</section>';
}

function contact_post(): void
{
    $content = site_content();
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));
    $error = null;
    if (mb_strlen($name) < 2 || filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($message) < 10) {
        $error = 'Sprawdź poprawność pól formularza.';
    }
    if (preg_match('/[\r\n]/', $name . $email) === 1) {
        $error = 'Sprawdź poprawność pól formularza.';
    }
    if ($error !== null) {
        header('Location: /kontakt?error=' . rawurlencode($error), true, 303);
        exit;
    }

    $to = (string) ($content['contact']['email'] ?? 'biuro@homespot.com.pl');
    $body = "Imię: {$name}\nE-mail: {$email}\nTelefon: {$phone}\n\n{$message}\n";
    $headers = "From: Homespot <biuro@homespot.com.pl>\r\nReply-To: {$email}\r\nContent-Type: text/plain; charset=UTF-8";
    $sent = mail($to, 'Wiadomość ze strony Homespot', $body, $headers);
    header('Location: /kontakt?' . ($sent ? 'sent=1' : 'error=' . rawurlencode('Nie udało się wysłać wiadomości.')), true, 303);
    exit;
}
