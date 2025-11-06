<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Services\RoleService;
use Carbon\Carbon;
use Illuminate\Routing\Controller;

class ScheduleController extends Controller
{
    private $roleService;

    public function __construct(
        RoleService $roleService
    ){
        $this->roleService = $roleService;
    }

    public function index(){
        $userinfo = session()->get('userlogin');

        $user_id = $userinfo->user_id;

        $units = $this->roleService->getUnitsByUserId($user_id);

        return view('pages.schedule.list', [
            'units' => $units,
        ]);
        // return redirect('docs');
    }

    public function calendar(){
        $schedules = Schedule::query()
            ->where('is_disabled', false)
            ->whereNotNull('planned_from')
            ->whereNotNull('planned_to')
            ->get([
                'sch_id', 
                'name', 
                'description', 
                'planned_from', 
                'planned_to', 
                'realized_from', 
                'realized_to', 
                'is_pkpt'
            ]);

        $schedules = $schedules->map(function($sch) {
            $start = $sch->planned_from->format('Y-m-d');
            $end = $sch->planned_to->addDay()->format('Y-m-d');
            $status = "belum_realisasi";
            $additionalInfo = "<span class='text-danger fs-6'>(Belum realisasi)</span>";

            if(!empty($sch->realized_from) && !empty($sch->realized_to)){
                $start = $sch->realized_from->format('Y-m-d');
                $end = $sch->realized_to->addDay()->format('Y-m-d');
                $status = "sudah_realisasi";

                if($sch->getScoring() == 0.5){
                    Carbon::setLocale('id');
                    $additionalInfo = "<span class='badge bg-danger text-white fw-bold fs-7'>(Rencana ".$sch->planned_from->translatedFormat('d F Y').")</span>";
                    $status = "perlu_perhatian";
                }else{
                    if(
                        $sch->realized_from->between($sch->planned_from, $sch->planned_to) 
                        && $sch->realized_to->between($sch->planned_from, $sch->planned_to)
                    ){
                        $additionalInfo = "<span class='badge bg-success text-white fw-bold fs-7'>(Realisasi sesuai)</span>";
                        $status = "sesuai";
                    }else{
                        $additionalInfo = "<span class='badge bg-warning text-dark fw-bold fs-7'>(Realisasi masih dalam bulan yang sama)</span>";
                        $status = "perhatian";
                    }
                }
            }

            return [
                'title' => $sch->name,
                'start' => $start,
                'end' => $end,
                'is_pkpt' => $sch->is_pkpt,
                'color' => $sch->is_pkpt ? '#0d6efd' : '#6c757d',
                'description' => $sch->description,
                'additional_info' => $additionalInfo,
                'status' => $status
            ];
        });

        // return view('pages.calendar', ['schedules' => $schedules]);
        return view('pages.calendar', compact('schedules'));
    }

    public function report(){
        $params = request()->all();
        
        $userinfo = session()->get('userlogin');
        $user_id = $userinfo->user_id;
        $units = $this->roleService->getUnitsByUserId($user_id);

        return view('pages.report', [
            'units' => $units,
        ]);
    }
}
