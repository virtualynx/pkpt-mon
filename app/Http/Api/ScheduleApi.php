<?php

namespace App\Http\Api;

use App\Dto\ApiResponse;
use App\Models\Masters\DoctypeRequirement;
use App\Models\Schedule;
use App\Models\TrxRequest;
use App\Models\TrxRequestDocument;
use App\Models\TrxRevisionNotes;
use App\Services\PermitService;
use App\Services\PositionService;
use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ScheduleApi extends Controller
{
    public function __construct(){
    }
    
    public function dt_list(){
        $params = request()->all();

        $query = Schedule::query()
            ->where('is_disabled', 0);

        $totalRecords = $query->count();

        //search filter here

        $filteredRecords = $query->count();

        $query
            ->skip($params['start'])
            ->take($params['length']);

        $date_order = null;
        $dt_order_columns = dt_get_order_columns($params['columns'], $params['order']);
        foreach($dt_order_columns as $row){
            if($row['column'] == 'planning' || $row['column'] == 'realization'){
                $date_order = $row;
                break;
            }
        }

        if(!empty($date_order)){
            $date_column = null;
            if($date_order['column'] == 'planning'){
                $date_column = 'planned_from';
            }else{
                $date_column = 'realized_from';
            }
            $query->orderBy($date_column, $date_order['dir']);
        }else if(count($dt_order_columns) > 0 && $dt_order_columns[0]['column'] != 'DT_RowIndex'){
            elo_order_dt($query, $params['columns'], $params['order']);
        }else{
            $query->orderBy('planned_from', 'asc');
        }

        $rs = $query->get();

        $data = [];
        $index = $params['start'] + 1;
        foreach ($rs as $row) {
            $planned_from = !empty($row->planned_from)? $row->planned_from->format('d-m-Y'): '';
            $planned_to = !empty($row->planned_to)? $row->planned_to->format('d-m-Y'): '';

            $scoring = 0;
            $realization = '<span class="text-danger">Belum realisasi</span>';
            if(!empty($row->realized_from) && !empty($row->realized_to)){
                $realized_from = $row->realized_from->format('d-m-Y');
                $realized_to = $row->realized_to->format('d-m-Y');
                $realization = format_date_view($realized_from)."</br> s.d </br>".format_date_view($realized_to);
                
                $scoring = $row->isRealizedInSameMonthAsPlanned()? 1: 0.5;
                if($scoring == 0.5){
                    $realization .= "</br>"."(Rencana ".format_date_view($planned_from).")";
                }
            }

            $data[] = [
                'DT_RowIndex' => $index++,
                'sch_id' => $row->sch_id,
                'name' => $row->name,
                'description' => $row->description,
                'is_pkpt' => $row->is_pkpt,
                // 'planned_from' => $row->created_at->format('d-m-Y H:i'),
                'planned_from' => $planned_from,
                'planned_to' => $planned_to,

                'planning' => format_date_view($planned_from)."</br> s.d </br>".format_date_view($planned_to),
                'realization' => $realization,

                'actions' => null, // Will be filled by JS
                // 'is_own' => $row->created_by == $user->user_id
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

        if(!empty($params['unit_id']) && $params['unit_id'] != '-'){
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
            $query->orWhereMonth('realized_from', intval($params['periode']));
        }

        $scheds = $query
            ->orderBy('planned_from')
            ->get();

        $datas = [];
        foreach($scheds as $row){
            $planned_from = $row->planned_from->format('d-m-Y');
            $planned_to = $row->planned_to->format('d-m-Y');
            
            $planned_month = $row->planned_from->month;
            $realized_month = $row->realized_from ? $row->realized_from->month : null;
            
            $scoring = $row->getScoring();
            $realization_text = $row->getRealizationStatusText();

            // for periode of semesters
            if(in_array($params['periode'], ['semester-1', 'semester-2'])){
                // if($scoring == 0.5){
                //     $scoring = 1;
                // }
            }else{ // for periode of specific month
                if(!empty($realized_month) && $realized_month != $planned_month){
                    if(intval($params['periode']) != $planned_month){
                        $realization_text = $row->getRealizationStatusText(true);
                        $scoring = 0;
                    }
                }
            }
            
            $datas[] = [
                'name' => $row->name,
                'is_pkpt' => $row->is_pkpt,
                'planning' => format_date_view($planned_from)."</br> s.d </br>".format_date_view($planned_to),
                'realization' => $realization_text,
                'scoring' => $scoring,
                'is_realization' => false
            ];

            // if(in_array($params['periode'], ['semester-1', 'semester-2']) && $scoring == 0.5){
            //     $datas[] = [
            //         'name' => $row->name." (Realisasi)",
            //         'is_pkpt' => $row->is_pkpt,
            //         'planning' => format_date_view($planned_from)."</br> s.d </br>".format_date_view($planned_to),
            //         'realization' => $realization_text,
            //         'scoring' => $scoring,
            //         'is_realization' => true
            //     ];
            // }
        }

        return response()->json(new ApiResponse($datas));
    }

    public function reportExcel()
    {
        $params = request()->all();
        
        // Reuse the same data logic from report() method
        $query = Schedule::query()
            ->whereYear('planned_from', $params['year']);

        if(!empty($params['unit_id']) && $params['unit_id'] != '-'){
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
            $query->orWhereMonth('realized_from', intval($params['periode']));
        }

        $scheds = $query->orderBy('planned_from')->get();

        // Generate Excel file
        return $this->generateExcel($scheds, $params['year'], $params['periode']);
    }

    private function generateExcel($scheds, $year, $periode)
    {
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        // Set headers
        $sheet->setCellValue('A1', 'REKAPITULASI KEPATUHAN PELAKSANAAN PKPT');
        $sheet->setCellValue('A2', 'Tahun: ' . $year);
        $sheet->setCellValue('A3', 'Periode: ' . $this->getPeriodeText($periode));
        
        // Table headers
        $headers = ['NO', 'Kegiatan', 'PKPT / Non', 'Tanggal Perencanaan', 'Tanggal Realisasi', 'Perencanaan PKPT', 'Perencanaan Non PKPT', 'Realisasi PKPT', 'Realisasi Non PKPT'];
        $sheet->fromArray($headers, null, 'A5');
        
        // Merge header cells for better layout
        $sheet->mergeCells('A1:I1');
        $sheet->mergeCells('A2:I2');
        $sheet->mergeCells('A3:I3');
        
        // Style headers
        $sheet->getStyle('A1:I1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A5:I5')->getFont()->setBold(true);
        $sheet->getStyle('A1:I5')->getAlignment()->setHorizontal('center');
        
        // Add data rows
        $row = 6;
        $totalPkptPlan = 0;
        $totalNonPkptPlan = 0;
        $totalPkptRealization = 0;
        $totalNonPkptRealization = 0;
        
        foreach($scheds as $index => $schedule) {
            $plannedDate = $schedule->planned_from->format('d-m-Y') . " s.d " . $schedule->planned_to->format('d-m-Y');
            $realizationDate = $schedule->getRealizationStatusText();
            $scoring = $schedule->getScoring();

            // for periode of semesters
            if(in_array($periode, ['semester-1', 'semester-2'])){
                // if($scoring == 0.5){
                //     $scoring = 1;
                // }
            }else{ // for periode of specific month
                $planned_month = $schedule->planned_from->month;
                $realized_month = $schedule->realized_from ? $schedule->realized_from->month : null;
                if(!empty($realized_month) && $realized_month != $planned_month){
                    if(intval($periode) != $planned_month){
                        $realizationDate = $schedule->getRealizationStatusText(true);
                        $scoring = 0;
                    }
                }
            }
            
            if($schedule->is_pkpt == 1){
                $totalPkptPlan += 1;
                $totalPkptRealization += $scoring;
            } else {
                $totalNonPkptPlan += 1;
                $totalNonPkptRealization += $scoring;
            }
            
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $schedule->name);
            $sheet->setCellValue('C' . $row, $schedule->is_pkpt ? 'PKPT' : 'Non-PKPT');
            $sheet->setCellValue('D' . $row, $plannedDate);
            $sheet->setCellValue('E' . $row, strip_tags($realizationDate));
            $sheet->setCellValue('F' . $row, $schedule->is_pkpt ? '✓' : '');
            $sheet->setCellValue('G' . $row, !$schedule->is_pkpt ? '✓' : '');
            $sheet->setCellValue('H' . $row, $schedule->is_pkpt ? $scoring : '');
            $sheet->setCellValue('I' . $row, !$schedule->is_pkpt ? $scoring : '');
            
            $row++;
        }
        
        // Add totals row
        $sheet->setCellValue('A' . $row, 'Total');
        $sheet->setCellValue('F' . $row, $totalPkptPlan);
        $sheet->setCellValue('G' . $row, $totalNonPkptPlan);
        $sheet->setCellValue('H' . $row, $totalPkptRealization);
        $sheet->setCellValue('I' . $row, $totalNonPkptRealization);
        
        // Add percentage row
        $row++;
        $sheet->setCellValue('A' . $row, 'Prosentase');
        $sheet->setCellValue('H' . $row, $totalPkptPlan > 0 ? number_format($totalPkptRealization / $totalPkptPlan * 100, 2) . '%' : '-');
        $sheet->setCellValue('I' . $row, $totalNonPkptPlan > 0 ? number_format($totalNonPkptRealization / $totalNonPkptPlan * 100, 2) . '%' : '-');
        
        // Style totals
        $sheet->getStyle('A' . ($row-1) . ':I' . $row)->getFont()->setBold(true);
        
        // Auto size columns
        foreach(range('A','I') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        
        // Create and return Excel file
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Laporan_Kepatuhan_PKPT_' . $year . '_' . $periode . '.xlsx"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }

    private function getPeriodeText($periode)
    {
        $periodeMap = [
            'semester-1' => 'Semester 1',
            'semester-2' => 'Semester 2',
            '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
            '04' => 'April', '05' => 'Mei', '06' => 'Juni',
            '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
            '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
        ];
        
        return $periodeMap[$periode] ?? $periode;
    }
}