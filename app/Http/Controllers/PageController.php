<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
     public function sejarah()
    {
        return view('pages.sejarah');
    }
}
