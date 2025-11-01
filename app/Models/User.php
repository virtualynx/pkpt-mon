<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\HasUuidPrimaryKey;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasUuidPrimaryKey, Auditable;

    protected $table = 'user';

    protected $primaryKey = 'user_id';

    protected $guarded = [];

    protected $with = ['roles'];

    public function roles()
    {
        return $this->hasMany(MxUserRole::class, 'user_id', 'user_id');
    }

    /**
     * Get formatted roles with unit information (as accessor)
     */
    public function getFormattedRolesAttribute()
    {
        $rs = MxUserRole::with('unit')->where('user_id', $this->user_id)->get();

        $results = [];
        foreach($rs as $row){
            $results[] = [
                'user_role_id' => $row->user_role_id,
                'role' => $row->role,
                'unit_id' => $row->unit_id,
                'unit' => $row->unit->name ?? null
            ];
        }

        return $results;
    }

    public function has_role($rolename, $unit_id = null){
        $roles = $this->roles();
        
        foreach($roles as $row){
            if($row['role'] == $rolename){
                if(!empty($unit_id)){
                    return $row['unit_id'] == $unit_id;
                }else{
                    return true;
                }
            }
        }

        return false;
    }

    // public function has_role($rolename, $unit_id = null){
    //     $query = $this->roles()
    //         ->where('user_id', $this->user_id)
    //         ->where('role', $rolename);

    //     if(!empty($unit_id)){
    //         $query->where('unit_id', $unit_id);
    //     }

    //     return $query->exists();
    // }
}
