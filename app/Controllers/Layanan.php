<?php

namespace App\Controllers;

class Layanan extends BaseController
{
    public function index()
    {
        return view('layanan'); // akan membuka file app/Views/pendaftaran.php
    }
}