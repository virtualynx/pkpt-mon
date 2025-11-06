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

    public function getScoring(){
        $scoring = 0;

        if(!empty($this->realized_from) && !empty($this->realized_to)){
            $scoring = $this->isRealizedInSameMonthAsPlanned()? 1: 0.5;
        }

        return $scoring;
    }

    public function getRealizationStatusText($showPlannedDateInWarning = false){
        $planned_from = $this->planned_from->format('d-m-Y');

        $realization = '<span class="text-danger">Belum realisasi</span>';
        if(!empty($this->realized_from) && !empty($this->realized_to)){
            $realized_from = $this->realized_from->format('d-m-Y');
            $realized_to = $this->realized_to->format('d-m-Y');
            $realization = format_date_view($realized_from)."</br> s.d </br>".format_date_view($realized_to);

            $scoring = $this->getScoring();
            if($scoring == 0.5){
                $realization .= "</br>"."<span class='text-danger'>(";
                if($showPlannedDateInWarning){
                    $realization .= "Rencana ".format_date_view($planned_from);
                }else{
                    $realization .= "Realisasi tidak sesuai jadwal";
                }
                $realization .= ")</span>";
            }
        }

        return $realization;
    }
}
