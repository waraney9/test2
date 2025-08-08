<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class pendaftaran extends BaseController
{
    public function index()
    {
        return view('pendaftaran'); // akan membuka file app/Views/pendaftaran.php
    }
}