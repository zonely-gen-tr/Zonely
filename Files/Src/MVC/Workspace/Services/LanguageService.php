<?php

namespace Zonely\MVC\Workspace\Services;

use Zonely\MVC\Workspace\Core\Runtime;
use Zonely\MVC\Workspace\Security\PathGuard;

final class LanguageService
{
    public function listLanguages()
    {
        Runtime::requirePermission('languages');
        $db = Runtime::database();
        if (!$db) {
            return array('languages' => array(), 'databaseAvailable' => false);
        }
        $stmt = $db->query('SELECT * FROM languages ORDER BY CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, row_order ASC, id DESC');
        $rows = $stmt ? $stmt->fetchAll(\PDO::FETCH_ASSOC) : array();
        foreach ($rows as &$row) {
            $path = $this->poPath((string) ($row['name'] ?? ''));
            $row['po_exists'] = is_file($path);
            $row['po_size'] = is_file($path) ? (int) @filesize($path) : 0;
            $row['po_path'] = $this->relativePoPath((string) ($row['name'] ?? ''));
            $row['translation_count'] = $this->countTranslations($path);
        }
        unset($row);
        return array('languages' => $rows, 'databaseAvailable' => true);
    }

    public function create($name, $flag)
    {
        Runtime::requirePermission('languages');
        $db = Runtime::database();
        if (!$db)
            throw new \RuntimeException('Database connection is not available.');
        $name = trim((string) $name);
        $flag = trim((string) $flag);
        if ($name === '' || !preg_match('/^[A-Za-z]{2,3}(?:_[A-Za-z]{2,4})?$/', $name)) {
            throw new \InvalidArgumentException('Language code is invalid. Use values such as tr_TR or en_US.');
        }
        if ($name === 'tr_TR')
            throw new \InvalidArgumentException('Base language cannot be recreated.');
        if (!preg_match('/^[A-Za-z]{2,3}$/', $flag))
            throw new \InvalidArgumentException('Flag code must contain 2 or 3 letters.');
        $check = $db->prepare('SELECT id FROM languages WHERE name = ?');
        $check->execute(array($name));
        if ($check->fetchColumn() !== false)
            throw new \InvalidArgumentException('Language already exists.');
        $account = Runtime::account();
        $stmt = $db->prepare('INSERT INTO languages (userid, name, flag, created_at) VALUES (?, ?, ?, ?)');
        $stmt->execute(array((int) ($account['id'] ?? 0), $name, $flag, date('Y-m-d H:i:s')));

        $po = $this->poPath($name);
        $dir = dirname($po);
        if (!is_dir($dir))
            @mkdir($dir, 0775, true);
        $template = Runtime::root() . '/Files/Lang/tr_TR.po';
        if (is_file($po)) {
        } elseif (is_file($template)) {
            $source = (string) file_get_contents($template);
            $content = OfflineTranslationService::blankTranslations($source, $name);
            if (@file_put_contents($po, $content, LOCK_EX) === false) {
                throw new \RuntimeException('Language template could not be saved.');
            }
        } else {
            $header = "msgid \"\"\nmsgstr \"\"\n\"Project-Id-Version: Zonely i18n\\n\"\n\"Language: {$name}\\n\"\n\"Content-Type: text/plain; charset=UTF-8\\n\"\n";
            @file_put_contents($po, $header, LOCK_EX);
        }
        $this->compile($po, preg_replace('/\.po$/i', '.mo', $po));
        return array('id' => (int) $db->lastInsertId(), 'name' => $name, 'po_path' => $this->relativePoPath($name));
    }

    public function toggle($id, $status)
    {
        Runtime::requirePermission('languages');
        $db = Runtime::database();
        if (!$db)
            throw new \RuntimeException('Database connection is not available.');
        $check = $db->prepare('SELECT is_default FROM languages WHERE id = ?');
        $check->execute(array((int) $id));
        $default = $check->fetchColumn();
        if ($default === false)
            throw new \InvalidArgumentException('Language not found.');
        if (!$status && (int) $default === 1)
            throw new \InvalidArgumentException('Default language cannot be disabled.');
        $stmt = $db->prepare('UPDATE languages SET is_active = ? WHERE id = ?');
        $stmt->execute(array($status ? 1 : 0, (int) $id));
        return array('id' => (int) $id, 'active' => (bool) $status);
    }

    public function setDefault($id)
    {
        Runtime::requirePermission('languages');
        $db = Runtime::database();
        if (!$db)
            throw new \RuntimeException('Database connection is not available.');
        $check = $db->prepare('SELECT id FROM languages WHERE id = ?');
        $check->execute(array((int) $id));
        if ($check->fetchColumn() === false)
            throw new \InvalidArgumentException('Language not found.');
        $db->beginTransaction();
        try {
            $db->exec('UPDATE languages SET is_default = 0');
            $stmt = $db->prepare('UPDATE languages SET is_default = 1, is_active = 1 WHERE id = ?');
            $stmt->execute(array((int) $id));
            $db->commit();
        } catch (\Throwable $e) {
            if ($db->inTransaction())
                $db->rollBack();
            throw $e;
        }
        return array('id' => (int) $id);
    }

    public function reorder(array $ids)
    {
        Runtime::requirePermission('languages');
        $db = Runtime::database();
        if (!$db)
            throw new \RuntimeException('Database connection is not available.');
        $ids = array_map('intval', $ids);
        if (count($ids) !== count(array_unique($ids)) || in_array(0, $ids, true)) {
            throw new \InvalidArgumentException('Invalid language ordering.');
        }
        $existing = $db->query('SELECT id FROM languages')->fetchAll(\PDO::FETCH_COLUMN);
        $expected = array_map('intval', $existing);
        $sorted = $ids;
        sort($sorted);
        sort($expected);
        if ($sorted !== $expected)
            throw new \InvalidArgumentException('Language list changed. Reload and try again.');
        $db->beginTransaction();
        try {
            $update = $db->prepare('UPDATE languages SET row_order = ? WHERE id = ?');
            foreach ($ids as $position => $id)
                $update->execute(array($position, $id));
            $db->commit();
        } catch (\Throwable $error) {
            if ($db->inTransaction())
                $db->rollBack();
            throw $error;
        }
        return array('ids' => $ids);
    }

    public function delete(array $ids)
    {
        Runtime::requirePermission('languages');
        $db = Runtime::database();
        if (!$db)
            throw new \RuntimeException('Database connection is not available.');
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), static function ($id) {
            return $id > 0;
        })));
        if (!$ids)
            throw new \InvalidArgumentException('Select at least one language.');
        $select = $db->prepare('SELECT id, name, is_default FROM languages WHERE id = ?');
        $rows = array();
        foreach ($ids as $id) {
            $select->execute(array($id));
            $row = $select->fetch(\PDO::FETCH_ASSOC);
            if (!$row)
                throw new \InvalidArgumentException('Language list changed. Reload and try again.');
            if ((int) $row['is_default'] === 1 || $row['name'] === 'tr_TR') {
                throw new \InvalidArgumentException('Default / base language cannot be deleted.');
            }
            $rows[] = $row;
        }
        $db->beginTransaction();
        try {
            $remove = $db->prepare('DELETE FROM languages WHERE id = ?');
            foreach ($ids as $id)
                $remove->execute(array($id));
            $db->commit();
        } catch (\Throwable $error) {
            if ($db->inTransaction())
                $db->rollBack();
            throw $error;
        }
        return array('deleted' => count($ids));
    }

    public function translateOffline($id)
    {
        Runtime::requirePermission('languages');
        $db = Runtime::database();
        if (!$db)
            throw new \RuntimeException('Database connection is not available.');
        $select = $db->prepare('SELECT name FROM languages WHERE id = ?');
        $select->execute(array((int) $id));
        $name = (string) $select->fetchColumn();
        if ($name === '')
            throw new \InvalidArgumentException('Language not found.');
        $source = $this->poPath($name);
        if (!is_file($source))
            throw new \RuntimeException('Translation source file is missing.');
        $original = (string) file_get_contents($source);
        $result = OfflineTranslationService::fillMissing($original, $name);
        $compiled = true;
        if ($result['translated'] > 0) {
            if (file_put_contents($source, $result['content'], LOCK_EX) === false) {
                throw new \RuntimeException('Translation file could not be saved.');
            }
            $compiled = $this->compile($source, preg_replace('/\.po$/i', '.mo', $source));
        }
        return array('translated' => $result['translated'], 'missing' => $result['missing'], 'total' => $result['total'], 'compiled' => $compiled, 'mode' => 'offline-dictionary');
    }

    public function compileLanguage($name)
    {
        $name = PathGuard::sanitizeSlug($name, '');
        $po = $this->poPath($name);
        if (!is_file($po))
            throw new \RuntimeException('PO file not found.');
        $mo = preg_replace('/\.po$/i', '.mo', $po);
        if (!$this->compile($po, $mo))
            throw new \RuntimeException('MO file could not be compiled.');
        return array('po' => $this->relativePoPath($name), 'mo' => str_replace('.po', '.mo', $this->relativePoPath($name)));
    }

    private function poPath($name)
    {
        $name = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $name);
        if ($name === 'tr_TR' && is_file(Runtime::root() . '/Files/Lang/tr_TR.po')) {
            return Runtime::root() . '/Files/Lang/tr_TR.po';
        }
        $domain = Runtime::domain();
        if (function_exists('i18n_dirs')) {
            $dirs = i18n_dirs($domain, $name);
            if (is_array($dirs) && isset($dirs[1]))
                return rtrim((string) $dirs[1], '/\\') . '/' . $name . '.po';
        }
        $domainCandidate = Runtime::root() . '/Files/Lang/' . $domain . '/' . $name . '/LC_MESSAGES/' . $name . '.po';
        if (is_file($domainCandidate) || is_dir(dirname($domainCandidate)))
            return $domainCandidate;
        return Runtime::root() . '/Files/Lang/' . $name . '/LC_MESSAGES/' . $name . '.po';
    }

    private function relativePoPath($name)
    {
        $path = str_replace('\\', '/', $this->poPath($name));
        $root = rtrim(str_replace('\\', '/', Runtime::root()), '/') . '/';
        return strpos($path, $root) === 0 ? substr($path, strlen($root . 'Files/Lang/')) : basename($path);
    }

    private function countTranslations($poFile)
    {
        if (!is_file($poFile))
            return 0;
        $content = @file_get_contents($poFile);
        if (!is_string($content))
            return 0;
        preg_match_all('/^msgstr\s+"(?!")(.+)"/m', $content, $matches);
        return isset($matches[0]) ? count($matches[0]) : 0;
    }

    private function compile($po, $mo)
    {
        if (function_exists('po_to_mo_compile'))
            return (bool) po_to_mo_compile($po, $mo);
        return false;
    }
}
