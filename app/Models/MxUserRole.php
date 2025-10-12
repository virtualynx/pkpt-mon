<?php

namespace App\Models;

use App\Models\Masters\Unit;
use App\Traits\Auditable;
use App\Traits\HasUuidPrimaryKey;
use Illuminate\Database\Eloquent\Model;

class MxUserRole extends Model
{
    use HasUuidPrimaryKey, Auditable;
    
    protected $table = 'mx_user_role';

    protected $primaryKey = 'user_role_id';

    protected $guarded = [];

    // Add this property for automatic eager loading
    protected $with = ['unit'];

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'unit_id');
    }
}
