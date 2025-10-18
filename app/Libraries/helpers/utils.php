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