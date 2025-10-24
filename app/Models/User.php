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

    public function has_role($rolename, $unit_id = null){
        $query = $this->roles()
            ->where('user_id', $this->user_id)
            ->where('role', $rolename);

        if(!empty($unit_id)){
            $query->where('unit_id', $unit_id);
        }

        return $query->exists();
    }
}
