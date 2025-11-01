<?php

namespace App\Http\Api;

use App\Dto\ApiResponse;
use App\Models\Masters\DoctypeRequirement;
use App\Models\MxUserRole;
use App\Models\Schedule;
use App\Models\TrxRequest;
use App\Models\TrxRequestDocument;
use App\Models\TrxRevisionNotes;
use App\Models\User;
use App\Services\PermitService;
use App\Services\PositionService;
use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UserApi extends Controller
{
    public function __construct(){
    }
    
    public function dt_list(){
        $params = request()->all();

        $query = User::query()
            ->where('is_disabled', 0);

        $totalRecords = $query->count();

        // Apply search filters if any
        $searchValue = $params['search']['value'] ?? '';
        if (!empty($searchValue)) {
            $query->where(function($q) use ($searchValue) {
                $q->where('name', 'like', "%{$searchValue}%")
                ->orWhere('email', 'like', "%{$searchValue}%")
                ->orWhere('username', 'like', "%{$searchValue}%");
            });
        }

        $filteredRecords = $query->count();

        $query
            ->skip($params['start'])
            ->take($params['length']);

        $dt_order_columns = dt_get_order_columns($params['columns'], $params['order']);

        if(count($dt_order_columns) > 0 && $dt_order_columns[0]['column'] != 'DT_RowIndex'){
            elo_order_dt($query, $params['columns'], $params['order']);
        }else{
            $query->orderBy('created_at', 'desc');
        }

        $rs = $query->get();

        $data = [];
        $index = 1;
        foreach ($rs as $row) {
            $data[] = [
                'DT_RowIndex' => $index++,
                'user_id' => $row->user_id,
                'username' => $row->username,
                'name' => $row->name,
                'email' => $row->email,
                'roles' => $row->roles,
                'formatted_roles' => $row->formatted_roles,
                'is_active' => $row->is_disabled == 0
            ];
        }

        return response()->json([
            'draw' => $params['draw'],
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data
        ]);
    }
    
    public function save(){
        $params = request()->all();

        // $params = request()->validate([
        //     'name' => 'required|string|max:255',
        //     'description' => 'nullable|string',
        //     'planned_from' => 'required|date',
        //     'planned_to' => 'required|date|after_or_equal:jadwal_mulai',
        //     'is_pkpt' => 'boolean'
        // ]);

        // Konversi format tanggal jika diperlukan
        $planned_from = Carbon::createFromFormat('d-m-Y', $params['planned_from'])->format('Y-m-d');
        $planned_to = Carbon::createFromFormat('d-m-Y', $params['planned_to'])->format('Y-m-d');

        $schedule = null;
        if(empty($params['edit_id'])){
            $schedule = new Schedule([
                'unit_id' => $params['unit_id'],
                'name' => $params['name'],
                'description' => $params['description'] ?? null,
                'planned_from' => $planned_from,
                'planned_to' => $planned_to,
                'is_pkpt' => isset($params['is_pkpt'])
            ]);
        }else{
            $schedule = Schedule::where('sch_id', $params['edit_id'])->first();

            $data = $params;
            unset($data['edit_id']);
            $data['planned_from'] = $planned_from;
            $data['planned_to'] = $planned_to;
            $data['is_pkpt'] = isset($params['is_pkpt']) && $params['is_pkpt'] == 'on';
            $schedule->update($data);
        }

        $schedule->save();

        return response()->json(new ApiResponse());
    }

    public function roles_save(){
        $params = request()->all();

        $response = new ApiResponse();

        DB::beginTransaction();
        try {
            $userId = $params['user_id'];

            $user = User::where('user_id', $userId)
                ->where('is_disabled', 0)
                ->first();

            if (!$user) {
                return response()->json(new ApiResponse(null, 1, 'User tidak ditemukan'));
            }

            $rolesParam = $params['roles'];

            // Update or create roles
            $submittedRoleIds = [];
            foreach ($rolesParam as $index => $roleData) {
                if (!empty($roleData['role_id'])) {
                    // Update existing role
                    $userRole = MxUserRole::where('user_role_id', $roleData['role_id'])
                        ->where('user_id', $user->user_id)
                        ->first();
                        
                    if ($userRole) {
                        $userRole->update([
                            'role' => $roleData['role'],
                            'name' => $roleData['role'],
                            'unit_id' => $roleData['unit_id'] ?? null
                        ]);
                        $submittedRoleIds[] = $userRole->user_role_id;
                    }
                } else {
                    // Create new role
                    $userRole = MxUserRole::create([
                        'user_id' => $user->user_id,
                        'role' => $roleData['role'],
                        'name' => $roleData['role'],
                        'unit_id' => $roleData['unit_id'] ?? null
                    ]);
                    $submittedRoleIds[] = $userRole->user_role_id;
                }
            }

            // Delete roles that weren't submitted
            $existingRoleIds = $user->roles->pluck('user_role_id')->toArray();
            $rolesToDelete = array_diff($existingRoleIds, $submittedRoleIds);
            if (!empty($rolesToDelete)) {
                MxUserRole::where('user_id', $user->user_id)
                    ->whereIn('user_role_id', $rolesToDelete)
                    ->delete();
            }

            $response->message = 'Roles berhasil disimpan';
            DB::commit();
        } catch (\Exception $e) {
            $response->status = $e->getCode();
            $response->message = $e->getMessage();
            DB::rollBack();
        }

        return response()->json($response);
    }

    public function roles_save2(){
        $params = request()->all();

        $response = new ApiResponse();

        DB::beginTransaction();
        try {
            $userId = $params['user_id'];

            $user = User::where('user_id', $userId)
                ->where('is_disabled', 0)
                ->first();

            if (!$user) {
                return response()->json(new ApiResponse(null, 1, 'User tidak ditemukan'));
            }

            // Process roles data
            $rolesParam = $params['roles'];
            $roles = [];
            if (is_array($rolesParam)) {
                foreach ($rolesParam as $roleData) {
                    $roleId = $roleData['role_id'];
                    if(empty($roleId)){
                        $roleId = Str::uuid()->toString();
                    }

                    $roles[] = [
                        'user_role_id' => $roleId,
                        'user_id' => $userId,
                        'role' => $roleData['role'],
                        'name' => $roleData['role'],
                        'unit_id' => $roleData['unit_id']
                    ];
                }
            }

            // Update user roles
            $user->roles()->sync($roles);
            // $user->roles = $roles;
            // $user->save();

            $response->message = 'Roles berhasil disimpan';
            DB::commit();
        } catch (\Exception $e) {
            $response->status = $e->getCode();
            $response->message = $e->getMessage();
            DB::rollBack();
        }

        return response()->json($response);
    }
    
    public function info($sch_id){
        $params = request()->all();

        $sched = Schedule::query()
            ->where('sch_id', $sch_id)
            ->first();

        return response()->json(new ApiResponse($sched));
    }
    
    public function delete(){
        $params = request()->all();

        $sch = Schedule::find($params['sch_id']);
        $sch->delete();

        return response()->json(new ApiResponse());
    }
    
    public function report(){
        $params = request()->all();

        $query = Schedule::query()
            ->whereYear('planned_from', $params['year']);

        if($params['unit_id'] != '-'){
            $query->where('unit_id', $params['unit_id']);
        }

        if($params['periode'] == 'semester-1'){
            $query
                ->whereMonth('planned_from', '>=', 1)
                ->whereMonth('planned_from', '<=', 6);
        }else if($params['periode'] == 'semester-2'){
            $query
                ->whereMonth('planned_from', '>=', 7)
                ->whereMonth('planned_from', '<=', 12);
        }else{
            $query->whereMonth('planned_from', intval($params['periode']));
        }

        $scheds = $query
            ->orderBy('planned_from')
            ->get();

        $datas = [];
        foreach($scheds as $row){
            $planned_from = $row->planned_from->format('d-m-Y');
            $planned_to = $row->planned_to->format('d-m-Y');

            $datas []= [
                'name' => $row->name,
                'is_pkpt' => $row->is_pkpt,
                'planning' => format_date_view($planned_from)."</br> s.d </br>".format_date_view($planned_to),
                'realization' => $row->getRealizationStatusText(),
                'scoring' => $row->getScoring()
            ];
        }

        return response()->json(new ApiResponse($datas));
    }
}