<?php

namespace Zonely\MVC\Controllers\Main;

use Zonely\MVC\Core\Controller;

class MainAuctionsController extends Controller
{
    public function index()
    {
        return $this->data(array());
    }
}
