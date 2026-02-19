<!DOCTYPE html>
<?php
require_once 'calculator.php';

$grossPay = 0;
$federalTax = 0;
$stateTax = 0;
$netPay = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hours = floatval($_POST["hours"]);
    $rate = floatval($_POST["rate"]);
    
    $payData = calculatePay($hours, $rate);
    
    $federalTax = $payData["gross_pay"] * 0.12;
    $stateTax = $payData["gross_pay"] * 0.05;
    $netPay = $payData["gross_pay"] - ($federalTax + $stateTax);    
}
?>

<html>
    <div class="inputForm">
        
        <head>
            <meta charset="UTF-8">
            <link rel="stylesheet" href="styles.css"/>
            <title>Weekly Pay Stub Calculator</title>
        </head> 
        
        <body>        
            <h2>Weekly Paycheck Calculator</h2>            
            <hr>        
            <form method="post">
            <label>Hours Worked: </label><br>
                <input type="number" step="0.01" name="hours" required placeholder="increments of 0.01"><br><br>
            
                <label>Hourly Rate ($): </label><br>
                <input type="number" step="0.01" name="rate" required placeholder="increments of 0.01"><br><br>
            
                <input type="submit" value="Calculate">
            </form>
            
            <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
            
            <H3>Pay Stub Summary</H3>
            
            <p><strong>Regular Hours: </strong> <?= $payData["regular_hours"] ?></p>
            <p><strong>Overtime Hours: </strong> <?= $payData["overtime_hours"] ?></p>
            
            <p><strong>Regular Pay: </strong> $<?= number_format($payData["regular_pay"], 2) ?></p>
            <p><strong>Overtime Pay: </strong> $<?= number_format($payData["overtime_pay"], 2) ?></p>
            
            <hr>
            
            <p><strong>Gross Pay: </strong> $<?= number_format($payData["gross_pay"], 2) ?></p>
            <p><strong>Federal Tax (12%): </strong> $<?= number_format($federalTax, 2) ?></p>
            <p><strong>State Tax (5%): </strong> $<?= number_format($stateTax, 2) ?></p>
            <p><strong>Net Pay: </strong> $<?= number_format($netPay, 2) ?></p>
            
            <?php endif; ?>
            
        </body>
    </div>
</html>
