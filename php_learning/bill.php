<?php
$units = 100;
$price = 5;

if ($units > 0) {
    $total_amount = $units * $price;

    if ($total_amount > 0) {
        $interest = ($total_amount * 20) / 100;

        $final_amount = $total_amount + $interest;

        echo "Total Units = " . $units . "<br>";
        echo "Unit Price = Rs. " . $price . "<br>";
        echo "Total Amount = Rs. " . $total_amount . "<br>";
        echo "Government Interest (20%) = Rs. " . $interest . "<br>";
        echo "Final Amount = Rs. " . $final_amount;
    } else {
        echo "Invalid Total Amount";
    }
} else {
    echo "Invalid Units";
}
?>