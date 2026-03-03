<?php

namespace App\Controllers;

use App\Libraries\TemplateService;

class Home extends BaseController
{
    public function index(): string
    {
        $templates = TemplateService::getAll();
        return view('landing', ['templates' => $templates]);
    }
}
