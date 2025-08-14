<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class TodoForm extends BaseController
{
    public function index()
    {
        return view('template/header')
            . view('template/sidebar')
            . view('content/list')
            . view('template/footer');
    }

    // ... method store tetap sama ...
}