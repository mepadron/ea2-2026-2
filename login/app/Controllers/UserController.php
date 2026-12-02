<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class UserController extends BaseController
{
    public function index()
    {
        $data = [
            "title" => "Usuarios",
        ];
        echo view('templates/header');
        echo view('user_view', $data);
        echo view('templates/footter');
    }

    public function students()
    {
        echo view('templates/header');
        echo view('studen_view');
        echo view('templates/footter');
    }
}
