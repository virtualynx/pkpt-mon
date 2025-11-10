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
        $response = new ApiResponse();

        DB::beginTransaction();
        try {
            $validator = Validator::make($params, [
                // 'name' => 'required|string|max:255',
                'email' => 'nullable|email',
                'login_type' => 'required|in:manual,google',
            ]);

            if ($validator->fails()) {
                return response()->json(new ApiResponse(null, 1, $validator->errors()->first()));
            }

            // Check if user already exists with email (for Google) or username (for manual)
            if ($params['login_type'] === 'google') {
                $existingUser = User::where('email', $params['email'])->first();
                if ($existingUser) {
                    return response()->json(new ApiResponse(null, 1, 'Email sudah terdaftar'));
                }
            } else {
                $existingUser = User::where('username', $params['username'])->first();
                if ($existingUser) {
                    return response()->json(new ApiResponse(null, 1, 'Username sudah terdaftar'));
                }
            }

            // Create user data
            $userData = [
                // 'name' => $params['name'],
                'name' => $params['email'],
                'email' => $params['email'] ?? null,
                'description' => $params['description'] ?? null,
                'is_disabled' => !($params['is_active'] ?? true),
                'is_google_login' => $params['login_type'] === 'google' ? 1 : 0,
            ];

            // Add username and password for manual login
            if ($params['login_type'] === 'manual') {
                $userData['username'] = $params['username'];
                $userData['password'] = bcrypt($params['password']);
            } else {
                // // For Google users, generate a random username from email
                // $userData['username'] = explode('@', $params['email'])[0] . '_google';
                $userData['username'] = $params['email'];
            }

            $user = User::create($userData);

            // Process and save roles
            if (isset($params['roles']) && is_array($params['roles'])) {
                foreach ($params['roles'] as $roleData) {
                    if (!empty($roleData['role'])) {
                        MxUserRole::create([
                            'user_id' => $user->user_id,
                            'role' => $roleData['role'],
                            'name' => $roleData['role'],
                            'unit_id' => $roleData['unit_id'] ?? null
                        ]);
                    }
                }
            }

            $response->message = 'User berhasil dibuat';
            DB::commit();
        } catch (\Exception $e) {
            $response->status = 1;
            $response->message = 'Error: ' . $e->getMessage();
            DB::rollBack();
        }

        return response()->json($response);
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
}