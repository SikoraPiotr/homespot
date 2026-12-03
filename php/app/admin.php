<?php

declare(strict_types=1);

function admin_login_page(?string $error = null): void
{
    if (admin_logged_in()) {
        header('Location: /admin', true, 302);
        exit;
    }
    $message = $error ? '<p class="field__error" role="alert">' . e($error) . '</p>' : '';
    echo '<!DOCTYPE html><html lang="pl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>Panel | Homespot</title><link rel="stylesheet" href="/assets/site.css"></head><body>';
    echo '<main class="admin"><div class="admin__shell"><section class="admin__card"><h1 class="admin__title">Panel treści</h1><p class="admin__lead">Zaloguj się, żeby zmieniać teksty, zespół i zdjęcia na stronie.</p>';
    echo '<form class="admin__form" method="post" action="/admin/login">' . $message;
    echo '<div class="field"><label class="field__label" for="user">Login</label><input class="field__control" id="user" name="username" autocomplete="username" required value="admin"></div>';
    echo '<div class="field"><label class="field__label" for="pass">Hasło</label><input class="field__control" id="pass" name="password" type="password" autocomplete="current-password" required></div>';
    echo '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
    echo '<button class="button button--primary" type="submit">Wejdź</button></form></section></div></main></body></html>';
}

function admin_login_post(): void
{
    try {
        require_csrf();
    } catch (Throwable $error) {
        admin_login_page($error->getMessage());
        return;
    }
    $user = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if (!attempt_login($user, $password)) {
        admin_login_page('Nieprawidłowe dane logowania.');
        return;
    }
    header('Location: /admin', true, 303);
    exit;
}

function admin_logout(): void
{
    logout_admin();
    header('Location: /admin/login', true, 303);
    exit;
}

function admin_page(): void
{
    require_admin();
    $content = site_content();
    $section = (string) ($_GET['sekcja'] ?? 'meta');
    $sections = [
        'meta' => 'Meta i hero',
        'home' => 'Strona główna',
        'about' => 'O nas',
        'services' => 'Usługi',
        'offers' => 'Oferty',
        'reviews' => 'Opinie',
        'team' => 'Zespół',
        'contact' => 'Kontakt',
        'social' => 'Social',
        'navigation' => 'Nawigacja',
    ];
    if (!isset($sections[$section])) {
        $section = 'meta';
    }
    $status = isset($_GET['ok']) ? 'Zapisano. Odśwież stronę publiczną, zmiana jest już widoczna.' : '';
    $error = isset($_GET['error']) ? (string) $_GET['error'] : '';

    echo '<!DOCTYPE html><html lang="pl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>Panel | Homespot</title><link rel="stylesheet" href="/assets/site.css"></head><body>';
    echo '<main class="admin"><div class="admin__shell admin__shell--wide">';
    echo '<header class="admin__topbar"><div><h1 class="admin__title">Panel treści</h1><p class="admin__lead">Zmiany zapisują się na serwerze i od razu wchodzą na stronę.</p></div><div class="admin__toolbar"><a class="button button--ghost" href="/" target="_blank" rel="noreferrer">Zobacz stronę</a><a class="button button--ghost" href="/admin/logout">Wyloguj</a></div></header>';
    if ($status !== '') {
        echo '<p class="admin__banner admin__status">' . e($status) . '</p>';
    }
    if ($error !== '') {
        echo '<p class="admin__banner field__error">' . e($error) . '</p>';
    }
    echo '<div class="admin__layout"><nav class="admin__nav" aria-label="Sekcje">';
    foreach ($sections as $id => $label) {
        $active = $id === $section ? ' admin__nav-item--active' : '';
        echo '<a class="admin__nav-item' . $active . '" href="/admin?sekcja=' . e($id) . '">' . e($label) . '</a>';
    }
    echo '</nav><section class="admin__card"><form class="admin__form" method="post" action="/admin?sekcja=' . e($section) . '" enctype="multipart/form-data">';
    echo '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '"><input type="hidden" name="section" value="' . e($section) . '">';
    echo admin_fields($content, $section);
    echo '<div class="admin__toolbar"><button class="button button--primary" type="submit" name="action" value="save">Zapisz</button></div>';
    echo '</form></section></div></div></main></body></html>';
}

function admin_input(string $name, string $label, string $value, string $type = 'text'): string
{
    return '<div class="field"><label class="field__label" for="' . e($name) . '">' . e($label) . '</label><input class="field__control" id="' . e($name) . '" name="' . e($name) . '" type="' . e($type) . '" value="' . e($value) . '"></div>';
}

function admin_area(string $name, string $label, string $value): string
{
    return '<div class="field"><label class="field__label" for="' . e($name) . '">' . e($label) . '</label><textarea class="field__control field__control--area" id="' . e($name) . '" name="' . e($name) . '">' . e($value) . '</textarea></div>';
}

function admin_image(string $name, string $label, string $value, string $fileName = ''): string
{
    if ($fileName === '') {
        $fileName = $name . '_file';
    }
    $preview = $value !== '' ? '<img class="admin__image-thumb" src="' . e($value) . '" alt="">' : '<div class="admin__image-empty">Brak zdjęcia</div>';
    return '<div class="admin__image"><div class="admin__image-head"><strong>' . e($label) . '</strong></div>' . admin_input($name, 'Adres pliku', $value) . '<input class="field__control" type="file" name="' . e($fileName) . '" accept="image/jpeg,image/png,image/webp">' . $preview . '</div>';
}

function admin_fields(array $content, string $section): string
{
    return match ($section) {
        'meta' => admin_input('meta_title', 'Tytuł strony', (string) ($content['meta']['title'] ?? ''))
            . admin_area('meta_description', 'Opis', (string) ($content['meta']['description'] ?? ''))
            . admin_input('hero_slogan', 'Hasło na stronie głównej', (string) ($content['hero']['slogan'] ?? ''))
            . admin_input('hero_social', 'Nagłówek social', (string) ($content['hero']['socialHeading'] ?? ''))
            . admin_image('hero_image', 'Tło hero', (string) ($content['hero']['backgroundImage'] ?? ''))
            . admin_input('hero_alt', 'Opis tła', (string) ($content['hero']['backgroundAlt'] ?? '')),
        'home' => admin_home($content['home'] ?? []),
        'about' => admin_about($content['about'] ?? []),
        'services' => admin_services($content['services'] ?? []),
        'offers' => admin_offers($content['offers'] ?? []),
        'reviews' => admin_reviews($content['reviews'] ?? []),
        'team' => admin_team($content['team'] ?? []),
        'contact' => admin_contact($content['contact'] ?? []),
        'social' => admin_social($content['social'] ?? []),
        'navigation' => admin_navigation($content['navigation'] ?? []),
        default => '',
    };
}

function admin_home(array $home): string
{
    $intro = $home['intro'] ?? [];
    $html = '<h2 class="admin__subtitle">Wprowadzenie</h2>';
    $html .= admin_input('intro_eyebrow', 'Nadtytuł', (string) ($intro['eyebrow'] ?? ''));
    $html .= admin_input('intro_title', 'Tytuł', (string) ($intro['title'] ?? ''));
    $html .= admin_area('intro_paragraphs', 'Akapity, jeden w wierszu', implode("\n", $intro['paragraphs'] ?? []));
    $html .= admin_input('intro_cta_label', 'Tekst przycisku', (string) ($intro['ctaLabel'] ?? ''));
    $html .= admin_input('intro_cta_href', 'Adres przycisku', (string) ($intro['ctaHref'] ?? ''));
    $process = $home['process'] ?? [];
    $html .= '<h2 class="admin__subtitle">Proces</h2>';
    $html .= admin_input('process_eyebrow', 'Nadtytuł', (string) ($process['eyebrow'] ?? ''));
    $html .= admin_input('process_title', 'Tytuł', (string) ($process['title'] ?? ''));
    foreach ($process['steps'] ?? [] as $index => $step) {
        $html .= '<div class="admin__list-item"><h3 class="admin__list-title">Krok ' . ($index + 1) . '</h3>';
        $html .= '<input type="hidden" name="steps[' . $index . '][id]" value="' . e($step['id'] ?? '') . '">';
        $html .= admin_input('steps[' . $index . '][title]', 'Tytuł', (string) ($step['title'] ?? ''));
        $html .= admin_area('steps[' . $index . '][text]', 'Opis', (string) ($step['text'] ?? ''));
        $html .= '</div>';
    }
    foreach ($home['tiles'] ?? [] as $index => $tile) {
        $html .= '<div class="admin__list-item"><h3 class="admin__list-title">Kafel ' . e($tile['title'] ?? '') . '</h3>';
        $html .= '<input type="hidden" name="tiles[' . $index . '][id]" value="' . e($tile['id'] ?? '') . '">';
        $html .= admin_input('tiles[' . $index . '][title]', 'Tytuł', (string) ($tile['title'] ?? ''));
        $html .= admin_area('tiles[' . $index . '][description]', 'Opis', (string) ($tile['description'] ?? ''));
        $html .= admin_input('tiles[' . $index . '][href]', 'Adres', (string) ($tile['href'] ?? ''));
        $html .= admin_image('tiles[' . $index . '][imageSrc]', 'Zdjęcie', (string) ($tile['imageSrc'] ?? ''), 'tile_file_' . $index);
        $html .= admin_input('tiles[' . $index . '][imageAlt]', 'Opis zdjęcia', (string) ($tile['imageAlt'] ?? ''));
        $html .= '</div>';
    }
    return $html;
}

function admin_about(array $about): string
{
    $html = admin_input('about_eyebrow', 'Nadtytuł', (string) ($about['eyebrow'] ?? ''));
    $html .= admin_input('about_title', 'Tytuł', (string) ($about['title'] ?? ''));
    $html .= admin_area('about_lead', 'Zdanie w hero', (string) ($about['lead'] ?? ''));
    $html .= admin_input('about_closing_title', 'Tytuł zakończenia', (string) ($about['closingTitle'] ?? ''));
    $html .= admin_area('about_closing_text', 'Tekst zakończenia', (string) ($about['closingText'] ?? ''));
    $html .= admin_image('about_hero', 'Zdjęcie hero', (string) ($about['pageHeroImage'] ?? ''));
    foreach ($about['sections'] ?? [] as $index => $section) {
        $html .= '<div class="admin__list-item"><h3 class="admin__list-title">' . e($section['title'] ?? 'Sekcja') . '</h3>';
        $html .= '<input type="hidden" name="sections[' . $index . '][id]" value="' . e($section['id'] ?? '') . '">';
        $html .= admin_input('sections[' . $index . '][eyebrow]', 'Nadtytuł', (string) ($section['eyebrow'] ?? ''));
        $html .= admin_input('sections[' . $index . '][title]', 'Tytuł', (string) ($section['title'] ?? ''));
        $html .= admin_area('sections[' . $index . '][paragraphs]', 'Akapity, jeden w wierszu', implode("\n", $section['paragraphs'] ?? []));
        $html .= admin_input('sections[' . $index . '][highlight]', 'Wyróżnienie', (string) ($section['highlight'] ?? ''));
        $html .= admin_input('sections[' . $index . '][highlightLabel]', 'Podpis wyróżnienia', (string) ($section['highlightLabel'] ?? ''));
        $html .= admin_image('sections[' . $index . '][imageSrc]', 'Zdjęcie', (string) ($section['imageSrc'] ?? ''), 'section_file_' . $index);
        $html .= admin_input('sections[' . $index . '][imageAlt]', 'Opis zdjęcia', (string) ($section['imageAlt'] ?? ''));
        $html .= '</div>';
    }
    return $html;
}

function admin_services(array $services): string
{
    $html = admin_input('services_eyebrow', 'Nadtytuł', (string) ($services['eyebrow'] ?? ''));
    $html .= admin_input('services_title', 'Tytuł', (string) ($services['title'] ?? ''));
    $html .= admin_area('services_lead', 'Wstęp', (string) ($services['lead'] ?? ''));
    $html .= admin_image('services_hero', 'Zdjęcie hero', (string) ($services['pageHeroImage'] ?? ''));
    foreach ($services['items'] ?? [] as $index => $item) {
        $html .= '<div class="admin__list-item"><input type="hidden" name="items[' . $index . '][id]" value="' . e($item['id'] ?? '') . '">';
        $html .= admin_input('items[' . $index . '][title]', 'Tytuł', (string) ($item['title'] ?? ''));
        $html .= admin_input('items[' . $index . '][subtitle]', 'Podtytuł', (string) ($item['subtitle'] ?? ''));
        $html .= admin_area('items[' . $index . '][description]', 'Opis', (string) ($item['description'] ?? ''));
        $html .= admin_image('items[' . $index . '][imageSrc]', 'Zdjęcie', (string) ($item['imageSrc'] ?? ''), 'item_file_' . $index);
        $html .= admin_input('items[' . $index . '][imageAlt]', 'Opis zdjęcia', (string) ($item['imageAlt'] ?? ''));
        $html .= '</div>';
    }
    return $html;
}

function admin_offers(array $offers): string
{
    $html = admin_input('offers_eyebrow', 'Nadtytuł', (string) ($offers['eyebrow'] ?? ''));
    $html .= admin_input('offers_title', 'Tytuł', (string) ($offers['title'] ?? ''));
    $html .= admin_area('offers_description', 'Opis', (string) ($offers['description'] ?? ''));
    $html .= admin_input('offers_cta_label', 'Tekst przycisku', (string) ($offers['ctaLabel'] ?? ''));
    $html .= admin_input('offers_cta_href', 'Adres portalu', (string) ($offers['ctaHref'] ?? ''));
    $html .= admin_image('offers_hero', 'Zdjęcie hero', (string) ($offers['pageHeroImage'] ?? ''));
    foreach ($offers['items'] ?? [] as $index => $item) {
        $html .= '<div class="admin__list-item"><input type="hidden" name="items[' . $index . '][id]" value="' . e($item['id'] ?? '') . '">';
        $html .= admin_input('items[' . $index . '][title]', 'Tytuł', (string) ($item['title'] ?? ''));
        $html .= admin_input('items[' . $index . '][href]', 'Link oferty', (string) ($item['href'] ?? ''));
        $html .= admin_image('items[' . $index . '][imageSrc]', 'Zdjęcie', (string) ($item['imageSrc'] ?? ''), 'item_file_' . $index);
        $html .= admin_input('items[' . $index . '][imageAlt]', 'Opis zdjęcia', (string) ($item['imageAlt'] ?? ''));
        $html .= '</div>';
    }
    return $html;
}

function admin_reviews(array $reviews): string
{
    $html = admin_input('reviews_eyebrow', 'Nadtytuł', (string) ($reviews['eyebrow'] ?? ''));
    $html .= admin_input('reviews_title', 'Tytuł', (string) ($reviews['title'] ?? ''));
    $html .= admin_area('reviews_lead', 'Wstęp', (string) ($reviews['lead'] ?? ''));
    $html .= admin_image('reviews_hero', 'Zdjęcie hero', (string) ($reviews['pageHeroImage'] ?? ''));
    $html .= '<p class="admin__hint">Nowa opinia: zostaw puste imię, a na dole zaznacz „Dodaj opinię”.</p>';
    foreach ($reviews['items'] ?? [] as $index => $item) {
        $html .= '<div class="admin__review"><input type="hidden" name="items[' . $index . '][id]" value="' . e($item['id'] ?? '') . '">';
        $html .= admin_input('items[' . $index . '][author]', 'Autor', (string) ($item['author'] ?? ''));
        $html .= admin_area('items[' . $index . '][quote]', 'Opinia', (string) ($item['quote'] ?? ''));
        $html .= admin_input('items[' . $index . '][rating]', 'Ocena 1-5', (string) ($item['rating'] ?? '5'), 'number');
        $html .= '<label><input type="checkbox" name="items[' . $index . '][remove]" value="1"> Usuń tę opinię</label></div>';
    }
    $html .= '<label><input type="checkbox" name="add_review" value="1"> Dodaj opinię</label>';
    return $html;
}

function admin_team(array $team): string
{
    $html = admin_input('team_eyebrow', 'Nadtytuł', (string) ($team['eyebrow'] ?? ''));
    $html .= admin_input('team_title', 'Tytuł', (string) ($team['title'] ?? ''));
    $html .= admin_area('team_intro', 'Wstęp', (string) ($team['intro'] ?? ''));
    $html .= admin_area('team_join', 'Tekst rekrutacji', (string) ($team['joinText'] ?? ''));
    $html .= admin_input('team_join_label', 'Tekst linku', (string) ($team['joinLinkLabel'] ?? ''));
    $html .= admin_input('team_join_email', 'E-mail rekrutacji', (string) ($team['joinEmail'] ?? ''));
    $html .= admin_image('team_hero', 'Zdjęcie hero', (string) ($team['pageHeroImage'] ?? ''));
    $html .= '<p class="admin__hint">Nowa osoba pojawi się pod obecną listą.</p>';
    foreach ($team['members'] ?? [] as $index => $member) {
        $html .= '<div class="admin__list-item"><input type="hidden" name="members[' . $index . '][id]" value="' . e($member['id'] ?? '') . '">';
        $html .= admin_input('members[' . $index . '][name]', 'Imię i nazwisko', (string) ($member['name'] ?? ''));
        $html .= admin_input('members[' . $index . '][role]', 'Rola', (string) ($member['role'] ?? ''));
        $html .= admin_input('members[' . $index . '][license]', 'Licencja', (string) ($member['license'] ?? ''));
        $html .= admin_input('members[' . $index . '][email]', 'E-mail', (string) ($member['email'] ?? ''));
        $html .= admin_input('members[' . $index . '][phone]', 'Telefon', (string) ($member['phone'] ?? ''));
        $html .= admin_image('members[' . $index . '][imageSrc]', 'Portret', (string) ($member['imageSrc'] ?? ''), 'member_file_' . $index);
        $html .= admin_input('members[' . $index . '][imageAlt]', 'Opis zdjęcia', (string) ($member['imageAlt'] ?? ''));
        $html .= '<label><input type="checkbox" name="members[' . $index . '][remove]" value="1"> Usuń osobę</label></div>';
    }
    $html .= '<label><input type="checkbox" name="add_member" value="1"> Dodaj agenta</label>';
    return $html;
}

function admin_contact(array $contact): string
{
    return admin_input('contact_eyebrow', 'Nadtytuł', (string) ($contact['eyebrow'] ?? ''))
        . admin_input('contact_title', 'Tytuł', (string) ($contact['title'] ?? ''))
        . admin_input('contact_office', 'Nazwa biura', (string) ($contact['officeTitle'] ?? ''))
        . admin_area('contact_address', 'Adres, jeden wiersz na linię', implode("\n", $contact['addressLines'] ?? []))
        . admin_input('contact_email', 'E-mail', (string) ($contact['email'] ?? ''))
        . admin_input('contact_maps', 'Link do mapy', (string) ($contact['mapsUrl'] ?? ''))
        . admin_input('contact_embed', 'Mapa osadzona', (string) ($contact['mapsEmbedUrl'] ?? ''))
        . admin_input('contact_success', 'Komunikat po wysłaniu', (string) ($contact['formSuccess'] ?? ''))
        . admin_image('contact_hero', 'Zdjęcie hero', (string) ($contact['pageHeroImage'] ?? ''));
}

function admin_social(array $social): string
{
    $html = '';
    foreach ($social as $index => $item) {
        $html .= '<div class="admin__list-item"><input type="hidden" name="items[' . $index . '][id]" value="' . e($item['id'] ?? '') . '">';
        $html .= admin_input('items[' . $index . '][label]', 'Nazwa', (string) ($item['label'] ?? ''));
        $html .= admin_input('items[' . $index . '][href]', 'Adres', (string) ($item['href'] ?? ''));
        $html .= '</div>';
    }
    return $html;
}

function admin_navigation(array $navigation): string
{
    $html = '';
    foreach ($navigation as $index => $item) {
        $html .= '<div class="admin__list-item"><input type="hidden" name="items[' . $index . '][id]" value="' . e($item['id'] ?? '') . '">';
        $html .= admin_input('items[' . $index . '][label]', 'Nazwa', (string) ($item['label'] ?? ''));
        $html .= admin_input('items[' . $index . '][href]', 'Adres', (string) ($item['href'] ?? ''));
        $html .= '</div>';
    }
    return $html;
}

function admin_save(): void
{
    require_admin();
    $section = (string) ($_POST['section'] ?? 'meta');
    try {
        require_csrf();
        $content = site_content();
        $content = apply_admin_section($content, $section, $_POST, $_FILES);
        persist_content($content);
        header('Location: /admin?sekcja=' . rawurlencode($section) . '&ok=1', true, 303);
    } catch (Throwable $error) {
        header('Location: /admin?sekcja=' . rawurlencode($section) . '&error=' . rawurlencode($error->getMessage()), true, 303);
    }
    exit;
}

function apply_admin_section(array $content, string $section, array $post, array $files): array
{
    return match ($section) {
        'meta' => apply_meta($content, $post, $files),
        'home' => apply_home($content, $post, $files),
        'about' => apply_about($content, $post, $files),
        'services' => apply_services($content, $post, $files),
        'offers' => apply_offers($content, $post, $files),
        'reviews' => apply_reviews($content, $post, $files),
        'team' => apply_team($content, $post, $files),
        'contact' => apply_contact($content, $post, $files),
        'social' => apply_links($content, 'social', $post, true),
        'navigation' => apply_links($content, 'navigation', $post, false),
        default => throw new InvalidArgumentException('Nieznana sekcja.'),
    };
}

function stored_image(string $postedPath, array $files, string $fileKey, string $current, string $label): string
{
    $uploaded = $files[$fileKey] ?? null;
    if (is_array($uploaded) && ($uploaded['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
        return store_upload($uploaded);
    }
    if (is_array($uploaded) && ($uploaded['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        throw new InvalidArgumentException('Nie udało się wgrać zdjęcia „' . $label . '”.');
    }
    $value = trim($postedPath);
    return $value === '' ? $current : media_src($value, $label);
}

function store_upload(array $file): string
{
    if (($file['size'] ?? 0) > 5_000_000) {
        throw new InvalidArgumentException('Zdjęcie może mieć najwyżej 5 MB.');
    }
    $tmp = (string) ($file['tmp_name'] ?? '');
    if ($tmp === '' || !is_uploaded_file($tmp)) {
        throw new InvalidArgumentException('Nie udało się wgrać zdjęcia.');
    }
    $mime = mime_content_type($tmp);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($extensions[$mime])) {
        throw new InvalidArgumentException('Dozwolone są zdjęcia JPG, PNG i WebP.');
    }
    $name = 'upload-' . bin2hex(random_bytes(8)) . '.' . $extensions[$mime];
    $target = media_path() . DIRECTORY_SEPARATOR . $name;
    if (!move_uploaded_file($tmp, $target)) {
        throw new InvalidArgumentException('Nie udało się zapisać zdjęcia.');
    }
    return '/media/' . $name;
}

function apply_meta(array $content, array $post, array $files): array
{
    $content['meta']['title'] = text_value($post['meta_title'] ?? '', 120, 'Tytuł strony');
    $content['meta']['description'] = text_value($post['meta_description'] ?? '', 300, 'Opis');
    $content['hero']['slogan'] = text_value($post['hero_slogan'] ?? '', 160, 'Hasło');
    $content['hero']['socialHeading'] = text_value($post['hero_social'] ?? '', 80, 'Nagłówek social');
    $content['hero']['backgroundImage'] = stored_image((string) ($post['hero_image'] ?? ''), $files, 'hero_image_file', (string) ($content['hero']['backgroundImage'] ?? ''), 'Tło hero');
    $content['hero']['backgroundAlt'] = text_value($post['hero_alt'] ?? '', 180, 'Opis tła');
    return $content;
}

function apply_home(array $content, array $post, array $files): array
{
    $content['home']['intro']['eyebrow'] = text_value($post['intro_eyebrow'] ?? '', 80, 'Nadtytuł');
    $content['home']['intro']['title'] = text_value($post['intro_title'] ?? '', 160, 'Tytuł');
    $content['home']['intro']['paragraphs'] = lines_value($post['intro_paragraphs'] ?? '', 8, 500, 'Akapity');
    $content['home']['intro']['ctaLabel'] = text_value($post['intro_cta_label'] ?? '', 80, 'Tekst przycisku');
    $content['home']['intro']['ctaHref'] = internal_path($post['intro_cta_href'] ?? '', 'Adres przycisku');
    $content['home']['process']['eyebrow'] = text_value($post['process_eyebrow'] ?? '', 80, 'Nadtytuł procesu');
    $content['home']['process']['title'] = text_value($post['process_title'] ?? '', 160, 'Tytuł procesu');
    foreach ($content['home']['process']['steps'] as $index => $step) {
        $row = $post['steps'][$index] ?? [];
        $content['home']['process']['steps'][$index]['title'] = text_value($row['title'] ?? '', 80, 'Tytuł kroku');
        $content['home']['process']['steps'][$index]['text'] = text_value($row['text'] ?? '', 300, 'Opis kroku');
    }
    foreach ($content['home']['tiles'] as $index => $tile) {
        $row = $post['tiles'][$index] ?? [];
        $content['home']['tiles'][$index]['title'] = text_value($row['title'] ?? '', 80, 'Tytuł kafla');
        $content['home']['tiles'][$index]['description'] = text_value($row['description'] ?? '', 240, 'Opis kafla');
        $content['home']['tiles'][$index]['href'] = internal_path($row['href'] ?? '', 'Adres kafla');
        $content['home']['tiles'][$index]['imageSrc'] = stored_image((string) ($row['imageSrc'] ?? ''), $files, 'tile_file_' . $index, (string) $tile['imageSrc'], 'Zdjęcie kafla');
        $content['home']['tiles'][$index]['imageAlt'] = text_value($row['imageAlt'] ?? '', 180, 'Opis zdjęcia');
    }
    return $content;
}

function apply_about(array $content, array $post, array $files): array
{
    $content['about']['eyebrow'] = text_value($post['about_eyebrow'] ?? '', 80, 'Nadtytuł');
    $content['about']['title'] = text_value($post['about_title'] ?? '', 160, 'Tytuł');
    $content['about']['lead'] = text_value($post['about_lead'] ?? '', 240, 'Zdanie w hero');
    $content['about']['closingTitle'] = text_value($post['about_closing_title'] ?? '', 160, 'Tytuł zakończenia');
    $content['about']['closingText'] = text_value($post['about_closing_text'] ?? '', 500, 'Tekst zakończenia');
    $content['about']['pageHeroImage'] = stored_image((string) ($post['about_hero'] ?? ''), $files, 'about_hero_file', (string) $content['about']['pageHeroImage'], 'Zdjęcie hero');
    foreach ($content['about']['sections'] as $index => $section) {
        $row = $post['sections'][$index] ?? [];
        $content['about']['sections'][$index]['eyebrow'] = text_value($row['eyebrow'] ?? '', 80, 'Nadtytuł');
        $content['about']['sections'][$index]['title'] = text_value($row['title'] ?? '', 160, 'Tytuł');
        $content['about']['sections'][$index]['paragraphs'] = lines_value($row['paragraphs'] ?? '', 8, 600, 'Akapity');
        $content['about']['sections'][$index]['highlight'] = text_value($row['highlight'] ?? '', 160, 'Wyróżnienie', false);
        $content['about']['sections'][$index]['highlightLabel'] = text_value($row['highlightLabel'] ?? '', 80, 'Podpis', false);
        $content['about']['sections'][$index]['imageSrc'] = stored_image((string) ($row['imageSrc'] ?? ''), $files, 'section_file_' . $index, (string) $section['imageSrc'], 'Zdjęcie');
        $content['about']['sections'][$index]['imageAlt'] = text_value($row['imageAlt'] ?? '', 180, 'Opis zdjęcia');
    }
    return $content;
}

function apply_services(array $content, array $post, array $files): array
{
    $content['services']['eyebrow'] = text_value($post['services_eyebrow'] ?? '', 80, 'Nadtytuł');
    $content['services']['title'] = text_value($post['services_title'] ?? '', 160, 'Tytuł');
    $content['services']['lead'] = text_value($post['services_lead'] ?? '', 400, 'Wstęp');
    $content['services']['pageHeroImage'] = stored_image((string) ($post['services_hero'] ?? ''), $files, 'services_hero_file', (string) $content['services']['pageHeroImage'], 'Zdjęcie hero');
    foreach ($content['services']['items'] as $index => $item) {
        $row = $post['items'][$index] ?? [];
        $content['services']['items'][$index]['title'] = text_value($row['title'] ?? '', 80, 'Tytuł');
        $content['services']['items'][$index]['subtitle'] = text_value($row['subtitle'] ?? '', 120, 'Podtytuł');
        $content['services']['items'][$index]['description'] = text_value($row['description'] ?? '', 600, 'Opis');
        $content['services']['items'][$index]['imageSrc'] = stored_image((string) ($row['imageSrc'] ?? ''), $files, 'item_file_' . $index, (string) ($item['imageSrc'] ?? ''), 'Zdjęcie');
        $content['services']['items'][$index]['imageAlt'] = text_value($row['imageAlt'] ?? '', 180, 'Opis zdjęcia', false);
    }
    return $content;
}

function apply_offers(array $content, array $post, array $files): array
{
    $content['offers']['eyebrow'] = text_value($post['offers_eyebrow'] ?? '', 80, 'Nadtytuł');
    $content['offers']['title'] = text_value($post['offers_title'] ?? '', 160, 'Tytuł');
    $content['offers']['description'] = text_value($post['offers_description'] ?? '', 400, 'Opis');
    $content['offers']['ctaLabel'] = text_value($post['offers_cta_label'] ?? '', 80, 'Tekst przycisku');
    $content['offers']['ctaHref'] = https_url($post['offers_cta_href'] ?? '', 'Adres portalu');
    $content['offers']['pageHeroImage'] = stored_image((string) ($post['offers_hero'] ?? ''), $files, 'offers_hero_file', (string) $content['offers']['pageHeroImage'], 'Zdjęcie hero');
    foreach ($content['offers']['items'] as $index => $item) {
        $row = $post['items'][$index] ?? [];
        $content['offers']['items'][$index]['title'] = text_value($row['title'] ?? '', 80, 'Tytuł');
        $content['offers']['items'][$index]['href'] = https_url($row['href'] ?? '', 'Link oferty');
        $content['offers']['items'][$index]['imageSrc'] = stored_image((string) ($row['imageSrc'] ?? ''), $files, 'item_file_' . $index, (string) $item['imageSrc'], 'Zdjęcie');
        $content['offers']['items'][$index]['imageAlt'] = text_value($row['imageAlt'] ?? '', 180, 'Opis zdjęcia');
    }
    return $content;
}

function apply_reviews(array $content, array $post, array $files): array
{
    $content['reviews']['eyebrow'] = text_value($post['reviews_eyebrow'] ?? '', 80, 'Nadtytuł');
    $content['reviews']['title'] = text_value($post['reviews_title'] ?? '', 160, 'Tytuł');
    $content['reviews']['lead'] = text_value($post['reviews_lead'] ?? '', 400, 'Wstęp');
    $content['reviews']['pageHeroImage'] = stored_image((string) ($post['reviews_hero'] ?? ''), $files, 'reviews_hero_file', (string) $content['reviews']['pageHeroImage'], 'Zdjęcie hero');
    $items = [];
    foreach ($content['reviews']['items'] as $index => $item) {
        $row = $post['items'][$index] ?? [];
        if (($row['remove'] ?? '') === '1') {
            continue;
        }
        $rating = (int) ($row['rating'] ?? 5);
        if ($rating < 1 || $rating > 5) {
            throw new InvalidArgumentException('Ocena musi być od 1 do 5.');
        }
        $item['author'] = text_value($row['author'] ?? '', 80, 'Autor');
        $item['quote'] = text_value($row['quote'] ?? '', 800, 'Opinia');
        $item['rating'] = $rating;
        $items[] = $item;
    }
    if (($post['add_review'] ?? '') === '1') {
        $items[] = ['id' => 'review-' . bin2hex(random_bytes(4)), 'author' => 'Nowy klient', 'quote' => 'Tu wpisz opinię klienta.', 'rating' => 5];
    }
    $content['reviews']['items'] = $items;
    return $content;
}

function apply_team(array $content, array $post, array $files): array
{
    $content['team']['eyebrow'] = text_value($post['team_eyebrow'] ?? '', 80, 'Nadtytuł');
    $content['team']['title'] = text_value($post['team_title'] ?? '', 160, 'Tytuł');
    $content['team']['intro'] = text_value($post['team_intro'] ?? '', 400, 'Wstęp');
    $content['team']['joinText'] = text_value($post['team_join'] ?? '', 300, 'Tekst rekrutacji');
    $content['team']['joinLinkLabel'] = text_value($post['team_join_label'] ?? '', 80, 'Tekst linku');
    $content['team']['joinEmail'] = email_value($post['team_join_email'] ?? '', 'E-mail rekrutacji');
    $content['team']['pageHeroImage'] = stored_image((string) ($post['team_hero'] ?? ''), $files, 'team_hero_file', (string) $content['team']['pageHeroImage'], 'Zdjęcie hero');
    $members = [];
    foreach ($content['team']['members'] as $index => $member) {
        $row = $post['members'][$index] ?? [];
        if (($row['remove'] ?? '') === '1') {
            continue;
        }
        $member['name'] = text_value($row['name'] ?? '', 80, 'Imię i nazwisko');
        $member['role'] = text_value($row['role'] ?? '', 80, 'Rola');
        $member['license'] = text_value($row['license'] ?? '', 80, 'Licencja', false);
        $member['email'] = email_value($row['email'] ?? '', 'E-mail');
        $member['phone'] = text_value($row['phone'] ?? '', 40, 'Telefon');
        $member['imageSrc'] = stored_image((string) ($row['imageSrc'] ?? ''), $files, 'member_file_' . $index, (string) $member['imageSrc'], 'Portret');
        $member['imageAlt'] = text_value($row['imageAlt'] ?? '', 180, 'Opis zdjęcia');
        $members[] = $member;
    }
    if (($post['add_member'] ?? '') === '1') {
        $members[] = [
            'id' => 'member-' . bin2hex(random_bytes(4)),
            'name' => 'Nowy agent',
            'role' => 'Pośrednik',
            'license' => '',
            'email' => 'biuro@homespot.com.pl',
            'phone' => '+48 ',
            'imageSrc' => '/media/team-placeholder.svg',
            'imageAlt' => 'Nowy agent',
        ];
    }
    $content['team']['members'] = array_values($members);
    return $content;
}

function apply_contact(array $content, array $post, array $files): array
{
    $content['contact']['eyebrow'] = text_value($post['contact_eyebrow'] ?? '', 80, 'Nadtytuł');
    $content['contact']['title'] = text_value($post['contact_title'] ?? '', 160, 'Tytuł');
    $content['contact']['officeTitle'] = text_value($post['contact_office'] ?? '', 80, 'Nazwa biura');
    $content['contact']['addressLines'] = lines_value($post['contact_address'] ?? '', 6, 120, 'Adres');
    $content['contact']['email'] = email_value($post['contact_email'] ?? '', 'E-mail');
    $content['contact']['mapsUrl'] = https_url($post['contact_maps'] ?? '', 'Link do mapy');
    $content['contact']['mapsEmbedUrl'] = https_url($post['contact_embed'] ?? '', 'Mapa osadzona');
    $content['contact']['formSuccess'] = text_value($post['contact_success'] ?? '', 200, 'Komunikat');
    $content['contact']['pageHeroImage'] = stored_image((string) ($post['contact_hero'] ?? ''), $files, 'contact_hero_file', (string) $content['contact']['pageHeroImage'], 'Zdjęcie hero');
    return $content;
}

function apply_links(array $content, string $key, array $post, bool $external): array
{
    foreach ($content[$key] as $index => $item) {
        $row = $post['items'][$index] ?? [];
        $content[$key][$index]['label'] = text_value($row['label'] ?? '', 40, 'Nazwa');
        $content[$key][$index]['href'] = $external
            ? https_url($row['href'] ?? '', 'Adres')
            : internal_path($row['href'] ?? '', 'Adres');
    }
    return $content;
}
