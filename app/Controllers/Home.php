<?php

namespace App\Controllers;

class Home extends BaseController
{
    // public function index(): string
    // {
        // die ("SEMANGAT");
        // return view('welcome_message');
  

    // public function kontak(): string  
    // {
         
    //      echo('kontak');
    // }
    //  public function index(): string  
    // {
    //     $data = [
    //         'nama' => 'engkong',
    //         'email' => 'engkong@mail.com',
    //         'umur' => '21',
    //         'jurusan' => 'DG',
    //         'email' => 'email@mail.com',
    //         'picture' => 'picture',

    //     ];

    //     return view('index', $data);
    // }  }
        
    public function index(): string  
    {
        $lowongan = [
            'nama' => 'engkong',
            'email' => 'engkong@mail.com',
            'umur' => '21',
            'jurusan' => 'DG',
            'email' => 'email@mail.com',
            'picture' => 'picture',

        ];

        return view('index', $lowongan);
    } 

    public function menu(): string  
    {
        
        return view('menu');
    }

    public function pendaftaran(): string  
    {
        
        return view('pendaftara');
    }



}
        

