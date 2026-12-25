<?php

namespace Zonely\MVC\Controllers\Main;

use Zonely\MVC\Core\Controller;
use Zonely\MVC\Services\HomeService;

class MainHomeController extends Controller
{
    public function index()
    {
        $data = (new HomeService())->prepare($this->request);
        $GLOBALS['__WIDGETS_BY_TYPE__'] = $data['widgetsByType'];
        return $this->data(array(
            'sliders' => $data['sliders'],
            'broadcastRows' => $data['broadcastRows'],
            'catRows' => $data['catRows'],
            'homePriorityImage' => $data['homePriorityImage'],
        ));
    }
}
