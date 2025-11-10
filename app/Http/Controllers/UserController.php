<?php

namespace App\Http\Controllers;

use App\Models\Masters\Unit;
use App\Models\Schedule;
use App\Services\RoleService;
use Carbon\Carbon;
use Illuminate\Routing\Controller; 

class UserController extends Controller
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

        // $units = $this->roleService->getUnitsByUserId($user_id);

        return view('pages.user_manage', [
            'roles' => $this->roleService->listAvailableRoles(),
            'units' => Unit::where('is_disabled', 0)->get()
        ]);
    }
}
