<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;

class ScheduleController extends Controller
{
    public function __construct()
    {
    }

    public function index(){
        return view('pages.schedule.list');
        // return redirect('docs');
    }
}
