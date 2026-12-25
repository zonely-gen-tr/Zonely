<?php

namespace Zonely\MVC\Workspace\Services;

use Zonely\MVC\Workspace\Core\Runtime;

require_once dirname(__DIR__, 2) . '/Services/NavigationService.php';

final class RouteFilterService
{
    private function service()
    {
        Runtime::requirePermission('routefilters');
        return \Zonely\MVC\Services\NavigationService::runtime();
    }

    public function listFilters($search = '')
    {
        $s = $this->service();
        $rows = $s->filters();
        $q = trim((string) $search);
        if ($q !== '')
            $rows = array_values(array_filter($rows, fn($r) => stripos(($r['name'] ?? '') . ' ' . $r['lastUrl'] . ' ' . $r['newUrl'], $q) !== false));
        return ['filters' => $rows, 'routes' => $s->catalog->all($s->filters())];
    }

    public function add($lastUrl, $newUrl)
    {
        $row = $this->service()->saveFilter(['lastUrl' => $lastUrl, 'newUrl' => $newUrl]);
        return ['status' => 'success', 'id' => $row['id']];
    }

    public function update($id, $lastUrl, $newUrl)
    {
        $this->service()->saveFilter(['id' => (int) $id, 'lastUrl' => $lastUrl, 'newUrl' => $newUrl]);
        return ['status' => 'success'];
    }

    public function delete(array $ids)
    {
        $s = $this->service();
        foreach (array_unique(array_map('intval', $ids)) as $id)
            $s->deleteFilter($id);
        return ['status' => 'success'];
    }

    public function reorder(array $ids)
    {
        $this->service()->reorderFilters($ids);
        return ['status' => 'success'];
    }
}
