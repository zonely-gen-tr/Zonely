<?php

declare(strict_types=1);

function zonely_community_label(string $label): string
{
    $locale = strtolower(substr(mvc_i18n_language_tag(), 0, 2));
    $forums = [
        'tr' => 'Forum',
        'en' => 'Forum',
        'cs' => 'Fórum',
        'de' => 'Forum',
        'es' => 'Foro',
        'fr' => 'Forum',
        'hi' => 'फ़ोरम',
        'hu' => 'Fórum',
        'it' => 'Forum',
        'ja' => 'フォーラム',
        'nb' => 'Forum',
        'nl' => 'Forum',
        'pl' => 'Forum',
        'pt' => 'Fórum',
        'ro' => 'Forum',
        'ru' => 'Форум',
        'sv' => 'Forum',
        'vi' => 'Diễn đàn',
        'zh' => '论坛',
    ];
    if (in_array($label, ['İstişare', 'İstişareler', 'Forum'], true)) {
        return $forums[$locale] ?? $forums['en'];
    }

    $applicationLabels = ['Müracaatlar' => 0, 'Müracaat Formları' => 1, 'Müracaatlarım' => 2];
    if (isset($applicationLabels[$label])) {
        $applications = [
            'tr' => ['Başvurular', 'Başvuru Formları', 'Başvurularım'],
            'en' => ['Applications', 'Application Forms', 'My Applications'],
            'cs' => ['Žádosti', 'Formuláře žádostí', 'Moje žádosti'],
            'de' => ['Bewerbungen', 'Bewerbungsformulare', 'Meine Bewerbungen'],
            'es' => ['Solicitudes', 'Formularios de solicitud', 'Mis solicitudes'],
            'fr' => ['Candidatures', 'Formulaires de candidature', 'Mes candidatures'],
            'hi' => ['आवेदन', 'आवेदन फ़ॉर्म', 'मेरे आवेदन'],
            'hu' => ['Jelentkezések', 'Jelentkezési űrlapok', 'Jelentkezéseim'],
            'it' => ['Candidature', 'Moduli di candidatura', 'Le mie candidature'],
            'ja' => ['応募', '応募フォーム', '自分の応募'],
            'nb' => ['Søknader', 'Søknadsskjemaer', 'Mine søknader'],
            'nl' => ['Aanmeldingen', 'Aanmeldformulieren', 'Mijn aanmeldingen'],
            'pl' => ['Zgłoszenia', 'Formularze zgłoszeniowe', 'Moje zgłoszenia'],
            'pt' => ['Candidaturas', 'Formulários de candidatura', 'Minhas candidaturas'],
            'ro' => ['Cereri', 'Formulare de cerere', 'Cererile mele'],
            'ru' => ['Заявки', 'Формы заявок', 'Мои заявки'],
            'sv' => ['Ansökningar', 'Ansökningsformulär', 'Mina ansökningar'],
            'vi' => ['Đơn đăng ký', 'Biểu mẫu đăng ký', 'Đơn đăng ký của tôi'],
            'zh' => ['申请', '申请表', '我的申请'],
        ];
        return ($applications[$locale] ?? $applications['en'])[$applicationLabels[$label]];
    }

    $translation = function_exists('_') ? _($label) : $label;
    if ($locale !== 'tr' && $translation !== $label && $translation !== '')
        return $translation;

    $value = strtr($label, [
        'İstişareye' => 'Foruma',
        'İstişareyi' => 'Forumu',
        'İstişareler' => 'Forum',
        'İstişare' => 'Forum',
        'Müracaat Edenler' => 'Başvuranlar',
        'Müracaat Edenlerin' => 'Başvuranların',
        'Müracaat Yapıldığında' => 'Başvuru Yapıldığında',
        'Müracaatlarım' => 'Başvurularım',
        'Müracaatları' => 'Başvuruları',
        'Müracaatlar' => 'Başvurular',
        'Müracaatın' => 'Başvurunun',
        'Müracaatı' => 'Başvuruyu',
        'Müracaat' => 'Başvuru',
    ]);
    return function_exists('_') ? _($value) : $value;
}

function zonely_community_menu_row(array $row): array
{
    $path = rtrim((string) ($row['link'] ?? ''), '/');
    $title = trim((string) ($row['title'] ?? ''));
    if ($path === '/consultations' && in_array($title, ['İstişare', 'İstişareler', 'Forum'], true)) {
        $row['title'] = zonely_community_label('Forum');
    }
    return $row;
}
