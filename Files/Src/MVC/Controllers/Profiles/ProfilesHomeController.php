<?php

namespace Zonely\MVC\Controllers\Profiles;

use Zonely\MVC\Core\Controller;

class ProfilesHomeController extends Controller
{
    public function index()
    {
        return $this->data(array());
    }
}
