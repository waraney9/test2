<?php

namespace App\Controllers;

class Jadwal extends BaseController
{
    public function index()
    {
        return view('jadwal'); // akan membuka file app/Views/pendaftaran.php
    }
}