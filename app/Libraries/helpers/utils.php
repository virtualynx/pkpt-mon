<?php

if (!function_exists('format_date_view')) {
    function format_date_view($dateString, $html_format = true)
    {
        if (!$dateString) return '';
        
        $months = [
            '01' => 'Januari',
            '02' => 'Februari', 
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];
        
        // Assuming your date is in DD-MM-YYYY format
        $parts = explode('-', $dateString);
        if (count($parts) === 3) {
            $day = $parts[0];
            $month = $months[$parts[1]] ?? $parts[1];
            $year = $parts[2];

            return "$day $month $year";
        }
        
        return $dateString;
    }
}

if (!function_exists('elo_order_dt')) {
    function elo_order_dt(&$query, $columns, $order)
    {
        $elo_columns = $query->getConnection()->getSchemaBuilder()->getColumnListing($query->getModel()->getTable());

        // foreach($order as $row_order){
        //     $col_idx = intval($row_order['column']);
        //     $dir = $row_order['dir'];
        //     $colname = $columns[$col_idx]['name'];
            
        //     if(!in_array($colname, $elo_columns))continue;

        //     $query->orderBy($colname, $dir);
        // }

        $dt_order_columns = dt_get_order_columns($columns, $order);
        foreach($dt_order_columns as $row_order){
            $colname = $row_order['column'];
            $dir = $row_order['dir'];
            
            if(!in_array($colname, $elo_columns))continue;

            $query->orderBy($colname, $dir);
        }
    }
}

if (!function_exists('dt_get_order_columns')) {
    function dt_get_order_columns($columns, $order)
    {
        $results = [];

        foreach($order as $row_order){
            $col_idx = intval($row_order['column']);
            $dir = $row_order['dir'];
            $colname = $columns[$col_idx]['name'];

            $results []= [
                'column' => $colname,
                'dir' => $dir
            ];
        }

        return $results;
    }
}