<?php

namespace App\Models;

use App\Traits\Auditable;
use App\Traits\HasUuidPrimaryKey;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasUuidPrimaryKey, Auditable;
    
    protected $table = 'schedule';

    protected $primaryKey = 'sch_id';

    protected $guarded = [];

    protected $casts = [
        'planned_from' => 'date',
        'planned_to' => 'date',
        'realized_from' => 'date',
        'realized_to' => 'date',
    ];
}
