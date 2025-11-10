<?php

namespace App\Services;

use App\Models\Document;
use App\Models\Masters\Position;
use App\Models\MxUserRole;
use App\Models\TrxRequest;
use App\Models\TrxRequestApproval;
use App\Models\TrxRequestDocument;
use App\Models\UserProfile;
use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class RoleService
{
    public const ROLE_ADMIN = 'ADMIN';
    public const ROLE_USER = 'USER';
    public const ROLE_ADMIN_INS1 = 'ADMIN_INS1';
    public const ROLE_ADMIN_INS2 = 'ADMIN_INS2';
    public const ROLE_ADMIN_INS3 = 'ADMIN_INS3';
    public const ROLE_ADMIN_INS4 = 'ADMIN_INS4';

    public function __construct()
    {

    }

    public function listAvailableRoles(){
        $results = [];

        $rs = MxUserRole::query()
            ->select('role')
            ->distinct()
            ->get();

        foreach($rs as $row){
            $results []= $row['role'];
        }

        return $results;
    }

    public function getRolesByUserId($user_id){
        $results = MxUserRole::query()
            // ->select('role', 'name')
            // ->distinct()
            ->where('user_id', $user_id)
            ->get();

        $results = json_decode(json_encode($results));
        
        $is_admin = false;
        foreach($results as $row){
            if($row->role == RoleService::ROLE_ADMIN){
                $is_admin = true;
                break;
            }
        }
        if($is_admin){
            $all_roles = $this->listAvailableRoles();
            foreach($all_roles as $row){
                $results []= $row;
            }
        }

        return $results;
    }

    public function getUnitsByUserId($user_id){
        // $roles = $this->getRolesByUserId($user_id);
        
        $roles = MxUserRole::query()
            // ->with('unit')
            ->where('user_id', $user_id)
            ->get();

        $added_units = [];
        $results = [];
        foreach($roles as $role){
            if(!in_array($role->unit->unit_id, $added_units)){
                $results []= $role->unit;
                $added_units []= $role->unit->unit_id;
            }
        }

        return $results;
    }
}