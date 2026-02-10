<?php

namespace App\Controllers;

use App\Models\DefaultIoModel;
use App\Models\IoLinkModel;
use App\Models\GroupModel;

class Home extends BaseController
{
    public function index(): string
    {       
        return view('welcome_message_new');
    }
}
