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

    public function isRealizedInSameMonthAsPlanned(): bool
    {
        if (!$this->realized_from || !$this->planned_from) {
            return false;
        }
        
        return $this->realized_from->format('Y-m') === $this->planned_from->format('Y-m');
    }
}
