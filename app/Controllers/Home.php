<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Memuat view landing_page.php
        return view('landing_page');
    }
}