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
        $schedules = Schedule::query()
            ->where('is_disabled', false)
            ->whereNotNull('planned_from')
            ->whereNotNull('planned_to')
            ->get(['sch_id', 'name', 'description', 'planned_from', 'planned_to', 'is_pkpt']);

        $schedules = $schedules->map(function($sch) {
            return [
                'title' => $sch->name,
                'start' => $sch->planned_from->format('Y-m-d'),
                'end' => $sch->planned_to ? $sch->planned_to->addDay()->format('Y-m-d') : null,
                'is_pkpt' => $sch->is_pkpt,
                'color' => $sch->is_pkpt ? '#0d6efd' : '#6c757d',
                'description' => $sch->description
            ];
        });

        // return view('pages.calendar', ['schedules' => $schedules]);
        return view('pages.calendar', compact('schedules'));
    }

    public function dashboard(){
        return view('pages.dashboard');
        // return redirect('docs');
    }
}
