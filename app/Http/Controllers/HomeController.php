<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Routing\Controller;

class HomeController extends Controller
{
    public function __construct()
    {
    }

    public function index(){
        
    }

    public function dashboard(){
        return view('pages.dashboard');
        // return redirect('docs');
    }
}
