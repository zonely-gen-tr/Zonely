<?php

namespace Zonely\MVC\Workspace\Services;

require_once __DIR__ . '/../../I18n/Runtime.php';

final class OfflineTranslationService
{
    private static function dictionary()
    {
        return array(
            'Dashboard' => array('tr' => \mvc_i18n_label('ui_74625f384aa00d0f'), 'de' => \mvc_i18n_label('ui_88991db751f4328d'), 'fr' => 'Tableau de bord', 'es' => 'Panel de control'),
            'Settings' => array('tr' => \mvc_i18n_label('ui_3c5de2b2a4be5044'), 'de' => 'Einstellungen', 'fr' => 'Paramètres', 'es' => 'Configuración'),
            'Save' => array('tr' => \mvc_i18n_label('ui_33802c4b04c94b46'), 'de' => 'Speichern', 'fr' => 'Enregistrer', 'es' => 'Guardar'),
            'Cancel' => array('tr' => \mvc_i18n_label('ui_417c01020134b19f'), 'de' => 'Abbrechen', 'fr' => 'Annuler', 'es' => 'Cancelar'),
            'Delete' => array('tr' => \mvc_i18n_label('ui_dd122751482c26c6'), 'de' => \mvc_i18n_label('ui_0767cd441101182f'), 'fr' => 'Supprimer', 'es' => 'Eliminar'),
            'Edit' => array('tr' => \mvc_i18n_label('ui_ab6f541f10055a62'), 'de' => 'Bearbeiten', 'fr' => 'Modifier', 'es' => 'Editar'),
            'Add' => array('tr' => \mvc_i18n_label('ui_c872023ae0b9bb09'), 'de' => \mvc_i18n_label('ui_19d6a24e10d3fe2b'), 'fr' => 'Ajouter', 'es' => 'Añadir'),
            'Create' => array('tr' => \mvc_i18n_label('ui_5acb4bff088127da'), 'de' => 'Erstellen', 'fr' => 'Créer', 'es' => 'Crear'),
            'Search' => array('tr' => \mvc_i18n_label('ui_5b31c69de880ffbb'), 'de' => 'Suchen', 'fr' => 'Rechercher', 'es' => 'Buscar'),
            'Language' => array('tr' => \mvc_i18n_label('ui_9c78548e5eeb871f'), 'de' => 'Sprache', 'fr' => 'Langue', 'es' => 'Idioma'),
            'Languages' => array('tr' => \mvc_i18n_label('ui_7d3cb33b0f7c4a64'), 'de' => 'Sprachen', 'fr' => 'Langues', 'es' => 'Idiomas'),
            'Name' => array('tr' => \mvc_i18n_label('ui_c54a9486f6f6d7e5'), 'de' => 'Name', 'fr' => 'Nom', 'es' => 'Nombre'),
            'Status' => array('tr' => \mvc_i18n_label('ui_1a6c32306196cf8a'), 'de' => 'Status', 'fr' => 'Statut', 'es' => 'Estado'),
            'Active' => array('tr' => \mvc_i18n_label('ui_cdbc1ca42faa1700'), 'de' => 'Aktiv', 'fr' => 'Actif', 'es' => 'Activo'),
            'Inactive' => array('tr' => \mvc_i18n_label('ui_944009dc0ea54160'), 'de' => 'Inaktiv', 'fr' => 'Inactif', 'es' => 'Inactivo'),
            'Default' => array('tr' => \mvc_i18n_label('ui_d18a500cc947d8c4'), 'de' => 'Standard', 'fr' => 'Par défaut', 'es' => 'Predeterminado'),
            'Enable' => array('tr' => \mvc_i18n_label('ui_a46b3e5b56015d9c'), 'de' => 'Aktivieren', 'fr' => 'Activer', 'es' => 'Activar'),
            'Disable' => array('tr' => \mvc_i18n_label('ui_8dc111fcbf9a914f'), 'de' => 'Deaktivieren', 'fr' => 'Désactiver', 'es' => 'Desactivar'),
            'Actions' => array('tr' => \mvc_i18n_label('ui_26086b20c3027bdd'), 'de' => 'Aktionen', 'fr' => 'Actions', 'es' => 'Acciones'),
            'Close' => array('tr' => \mvc_i18n_label('ui_8025c2941b975c10'), 'de' => 'Schließen', 'fr' => 'Fermer', 'es' => 'Cerrar'),
            'Back' => array('tr' => \mvc_i18n_label('ui_3c188d842c87706f'), 'de' => \mvc_i18n_label('ui_e8a6ac6b5954d63a'), 'fr' => 'Retour', 'es' => 'Volver'),
            'Next' => array('tr' => \mvc_i18n_label('ui_d6118a5f3dd845cd'), 'de' => 'Weiter', 'fr' => 'Suivant', 'es' => 'Siguiente'),
            'Previous' => array('tr' => \mvc_i18n_label('ui_baa3148270af3c2c'), 'de' => 'Vorherige', 'fr' => 'Précédent', 'es' => 'Anterior'),
            'Home' => array('tr' => 'Ana sayfa', 'de' => 'Startseite', 'fr' => 'Accueil', 'es' => 'Inicio'),
            'Products' => array('tr' => \mvc_i18n_label('ui_c79c275e52e35c78'), 'de' => 'Produkte', 'fr' => 'Produits', 'es' => 'Productos'),
            'Orders' => array('tr' => \mvc_i18n_label('ui_089acc68b3fb952b'), 'de' => 'Bestellungen', 'fr' => 'Commandes', 'es' => 'Pedidos'),
            'Users' => array('tr' => \mvc_i18n_label('ui_c5e4f45634977f84'), 'de' => 'Benutzer', 'fr' => 'Utilisateurs', 'es' => 'Usuarios'),
            'Account' => array('tr' => \mvc_i18n_label('ui_be44f9565a32d1f6'), 'de' => 'Konto', 'fr' => 'Compte', 'es' => 'Cuenta'),
            'Price' => array('tr' => \mvc_i18n_label('ui_1efd6928a05844ea'), 'de' => 'Preis', 'fr' => 'Prix', 'es' => 'Precio'),
            'Total' => array('tr' => \mvc_i18n_label('ui_dd4de63025757a7e'), 'de' => 'Gesamt', 'fr' => 'Total', 'es' => 'Total'),
            'Description' => array('tr' => \mvc_i18n_label('ui_573c28e70007647c'), 'de' => 'Beschreibung', 'fr' => 'Description', 'es' => 'Descripción'),
            'Category' => array('tr' => \mvc_i18n_label('ui_4d648dff26f2ed53'), 'de' => 'Kategorie', 'fr' => 'Catégorie', 'es' => 'Categoría'),
            'Categories' => array('tr' => \mvc_i18n_label('ui_be84ba0941ea79c7'), 'de' => 'Kategorien', 'fr' => 'Catégories', 'es' => 'Categorías'),
        );
    }

    public static function fillMissing($content, $locale)
    {
        $language = strtolower(explode('_', (string) $locale)[0]);
        $dictionary = self::dictionary();
        $translated = 0;
        $missing = 0;
        $total = 0;
        $result = preg_replace_callback('/^msgid ("(?:\\\\.|[^"\\\\])+")\r?\nmsgstr ""(?=\r?\n|$)/m',
            static function ($match) use ($language, $dictionary, &$translated, &$missing, &$total) {
                ++$total;
                $source = json_decode($match[1], true);
                if (!is_string($source) || $source === '')
                    return $match[0];
                $english = array_key_exists($source, $dictionary) ? $source : null;
                if ($english === null) {
                    foreach ($dictionary as $key => $row) {
                        if (($row['tr'] ?? null) === $source) {
                            $english = $key;
                            break;
                        }
                    }
                }
                $candidate = $english === null ? null : ($language === 'en' ? $english : ($dictionary[$english][$language] ?? null));
                if ($candidate === null) {
                    ++$missing;
                    return $match[0];
                }
                ++$translated;
                return 'msgid ' . $match[1] . "\nmsgstr " . json_encode($candidate, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }, (string) $content);
        return array('content' => $result, 'translated' => $translated, 'missing' => $missing, 'total' => $total);
    }

    public static function blankTranslations($content, $locale)
    {
        $chunks = preg_split('/(\r?\n){2,}/', (string) $content);
        foreach ($chunks as &$chunk) {
            if (preg_match('/^msgid ""\r?\nmsgstr ""/m', $chunk)) {
                $chunk = str_replace('Language: tr_TR', 'Language: ' . $locale, $chunk);
                continue;
            }
            $chunk = preg_replace_callback('/^(msgstr(?:\[\d+\])?) "(?:\\\\.|[^"\\\\])*"(?:\r?\n"(?:\\\\.|[^"\\\\])*")*/m',
                static function ($match) {
                    return $match[1] . ' ""';
                }, $chunk);
        }
        unset($chunk);
        return implode("\n\n", $chunks);
    }
}
