<?php

namespace App\Models\Masters;

use App\Traits\Auditable;
use App\Traits\HasUuidPrimaryKey;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasUuidPrimaryKey, Auditable;
    
    protected $table = 'master_unit';

    protected $primaryKey = 'unit_id';

    protected $guarded = [];
}
