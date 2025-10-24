<?php

namespace App\Http\Controllers;

use App\Services\RoleService;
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
