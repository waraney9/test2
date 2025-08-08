<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Lowongan extends BaseController
{
     public function index()
    {
        return view('lowongan');
    }
}

    