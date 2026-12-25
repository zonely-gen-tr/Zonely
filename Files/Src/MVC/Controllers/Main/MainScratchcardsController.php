<?php

namespace Zonely\MVC\Controllers\Main;

use Zonely\MVC\Core\Controller;

class MainScratchcardsController extends Controller
{
    public function index()
    {
        return $this->data(array());
    }
}
