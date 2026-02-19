<?php

function calculatePay($hours, $rate) {
    $regularHours = min($hours, 40);
    $overtimeHours = max($hours - 40, 0);
    
    $regularPay = $regularHours * $rate;
    $overtimePay = $overtimeHours * ($rate * 1.5);
    
    $grossPay = $regularPay + $overtimePay;
    
    return [
        "regular_hours" => $regularHours,
        "overtime_hours" => $overtimeHours,
        "regular_pay" => $regularPay,
        "overtime_pay" => $overtimePay,
        "gross_pay" => $grossPay
    ];
}

function calculateFederalTax($grossPay) {
    return $grossPay * 0.12; // 12% Federal Tax
}

function calculateStateTax($grossPay) {
    return $grossPay * 0.05; // 5% State Tax
}

function calculateNetPay($grossPay, $federalTax, $stateTax) {
    return $grossPay - ($federalTax + $stateTax);
}
