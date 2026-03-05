<?php

if (!function_exists('getDays')) {

    function getDays($startP, $endP)
    {
        $start = new DateTime($startP);
        $end = new DateTime($endP);

        $diff = $end->diff($start)->format("%a");

        if($end < $start){
            $diff = $diff * -1;
        }

        return $diff;
    }
}

function formatBytes(int $size, int $precision = 2)
{
    if ($size > 0) {
        $size = (int) $size;
        $base = log($size) / log(1024);
        $suffixes = array(' bytes', ' KB', ' MB', ' GB', ' TB');

        return round(pow(1024, $base - floor($base)), $precision) . $suffixes[floor($base)];
    } else {
        return $size;
    }
}

//REDUCING BALANCE
function r_loan_calculate($loan_amount, $loan_interest, $loan_years, $period = 12) {
    $loan_interest = $loan_interest / 100;
    $loan_monthly_interest = $loan_interest / $period;
    $number_of_payments = $loan_years * $period;
    return $loan_amount * ($loan_monthly_interest / (1 - pow(1 + $loan_monthly_interest, -$number_of_payments)));
}


function r_loan_calculate_total($loan_amount, $loan_interest, $loan_years, $period = 12) {
    $loan_interest = $loan_interest / 100;
    $loan_monthly_interest = $loan_interest / $period;
    $loan_monthly_payment = $loan_amount * ($loan_monthly_interest / (1 - pow(1 + $loan_monthly_interest, -$loan_years * $period)));
    return $loan_monthly_payment * $loan_years;
}

function r_loan_schedule($loan_amount, $loan_interest, $loan_years, $period = 12) {
    $loan_interest = $loan_interest / 100;
    $loan_monthly_interest = $loan_interest / $period;
    $loan_monthly_payment = $loan_amount * ($loan_monthly_interest / (1 - pow(1 + $loan_monthly_interest, -$loan_years * $period)));
    $loan_total_payment = $loan_monthly_payment * $loan_years * $period;
    $loan_balance = $loan_amount;
    $loan_schedule = array();
    for ($i = 0; $i < $loan_years * $period; $i++) {
        $loan_schedule[$i]['month'] = $i + 1;
        $loan_schedule[$i]['interest'] = $loan_balance * $loan_monthly_interest;
        $loan_schedule[$i]['principal'] = $loan_monthly_payment - $loan_schedule[$i]['interest'];
        $loan_balance = $loan_balance - $loan_schedule[$i]['principal'];
        $loan_schedule[$i]['balance'] = $loan_balance;
    }
    return $loan_schedule;
}

function r_loan_schedule_html($loan_amount, $loan_interest, $loan_years, $period =12) {
    $loan_schedule = r_loan_schedule($loan_amount, $loan_interest, $loan_years,$period);
    $loan_schedule_html = '<h4>Reducing Balance Loan Schedule</h4>';
    $loan_schedule_html .= '<table class="table table-striped table-bordered table-condensed">';
    $loan_schedule_html .= '<tr><th>Period</th><th>Payment</th><th>Profit</th><th>Principal</th><th>Balance</th></tr>';
    foreach ($loan_schedule as $row) {
        $loan_schedule_html .= '<tr>';
        $loan_schedule_html .= '<td>' . $row['month'] . '</td>';
        $loan_schedule_html .= '<td>' . number_format($row['interest'] + $row['principal'], 2) . '</td>';
        $loan_schedule_html .= '<td>' . number_format($row['interest'], 2) . '</td>';
        $loan_schedule_html .= '<td>' . number_format($row['principal'], 2) . '</td>';
        $loan_schedule_html .= '<td>' . number_format($row['balance'], 2) . '</td>';
        $loan_schedule_html .= '</tr>';
    }
    $loan_schedule_html .= '</table>';
    return $loan_schedule_html;
}

function r_loan_summary($loan_amount, $loan_interest, $loan_years, $period = 12): array
{
    $result = array();
    $loan_schedule = r_loan_schedule($loan_amount, $loan_interest, $loan_years,$period);
    $profit = 0;
    foreach ($loan_schedule as $row) {
        $profit = $profit + $row['interest'];
    }

    $result['profit'] = $profit ;
    $result['total_value'] = $loan_amount +  $profit;

    return $result;
}

//FLAT RATE
function loan_calculate($loan_amount, $loan_interest, $loan_years, $period = 12) {
    $loan_interest = $loan_interest / 100;
    return $loan_amount * ($loan_interest / 12);
}


function loan_calculate_total($loan_amount, $loan_interest, $loan_years, $period = 12) {
    $loan_interest = $loan_interest / 100;
    $loan_monthly_interest = $loan_amount * ($loan_interest / 12);
    return ($loan_amount/ $loan_years) + ($loan_monthly_interest);
}

function loan_summary($loan_amount, $loan_interest, $loan_years,$period = 12){
    $result = array();

    $result['profit'] = loan_calculate($loan_amount, $loan_interest, $loan_years, $period) * $loan_years;
    $result['total_value'] = $result['profit'] + $loan_amount;

    return $result;
}

function loan_schedule($loan_amount, $loan_interest, $loan_years, $period = 12) {

    $loan_monthly_interest = loan_calculate($loan_amount, $loan_interest, $loan_years, $period);
    $loan_monthly_payment = loan_calculate_total($loan_amount, $loan_interest, $loan_years, $period);

    $loan_balance = $loan_amount;
    $loan_schedule = array();
    for ($i = 0; $i < $loan_years; $i++) {
        $loan_schedule[$i]['month'] = $i + 1;
        $loan_schedule[$i]['interest'] = $loan_monthly_interest;
        $loan_schedule[$i]['principal'] = $loan_monthly_payment- $loan_monthly_interest;
        $loan_balance = $loan_balance - $loan_schedule[$i]['principal'];
        $loan_schedule[$i]['balance'] = $loan_balance;
    }
    return $loan_schedule;
}

function loan_schedule_html($loan_amount, $loan_interest, $loan_years, $period = 12) {
    $loan_schedule = loan_schedule($loan_amount, $loan_interest, $loan_years, $period);
    $loan_schedule_html = '<h4>Flat Rate Loan Schedule</h4>';
    $loan_schedule_html .= '<table class="table table-striped table-bordered table-condensed">';
    $loan_schedule_html .= '<tr><th>Period</th><th>Payment</th><th>Profit</th><th>Principal</th><th>Balance</th></tr>';
    foreach ($loan_schedule as $row) {
        $loan_schedule_html .= '<tr>';
        $loan_schedule_html .= '<td>' . $row['month'] . '</td>';
        $loan_schedule_html .= '<td>' . number_format($row['interest'] + $row['principal'], 2) . '</td>';
        $loan_schedule_html .= '<td>' . number_format($row['interest'], 2) . '</td>';
        $loan_schedule_html .= '<td>' . number_format($row['principal'], 2) . '</td>';
        $loan_schedule_html .= '<td>' . number_format($row['balance'], 2) . '</td>';
        $loan_schedule_html .= '</tr>';
    }
    $loan_schedule_html .= '</table>';
    return $loan_schedule_html;
}
