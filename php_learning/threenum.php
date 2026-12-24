<?php
$a = 10;
$b = 25;
$c = 15;

// Find maximum
if ($a > $b) {
    if ($a > $c) {
        $max = $a;
    } else {
        $max = $c;
    }
} else {
    if ($b > $c) {
        $max = $b;
    } else {
        $max = $c;
    }
}

// Find minimum
if ($a < $b) {
    if ($a < $c) {
        $min = $a;
    } else {
        $min = $c;
    }
} else {
    if ($b < $c) {
        $min = $b;
    } else {
        $min = $c;
    }
}

echo "Maximum Number = " . $max . "<br>";
echo "Minimum Number = " . $min;
?>