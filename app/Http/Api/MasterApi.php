<?php

namespace App\Http\Api;

use App\Dto\ApiResponse;
use App\Models\Masters\DoctypeRequirement;
use App\Models\Schedule;
use App\Models\TrxRequest;
use App\Models\TrxRequestDocument;
use App\Models\TrxRevisionNotes;
use App\Services\PermitService;
use App\Services\PositionService;
use App\Services\RoleService;
use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MasterApi extends Controller
{
    private $roleService;

    public function __construct(
        RoleService $roleService
    ){
        $this->roleService = $roleService;
    }
    
    public function roles(){
        $params = request()->all();

        $result = $this->roleService->listAvailableRoles();

        return response()->json(new ApiResponse($result));
    }
}