<!--  -->
<!-- 1) WAP to print a 4 × 4 star square pattern -->
<!-- * * * * -->
<!-- * * * * -->
<!-- * * * * -->
<!-- * * * * -->



<?php

    for($i=1; $i<=4; $i++){
        for($j=1; $j<=4;$j++){
            echo "* ";
        }
        echo "<br/>";
    }

     echo "<br/>";
      echo "<br/>";
       echo "<br/>";
        echo "<br/>";

        
//  2) WAP to print a right triangle star pattern
// *
// * *
// * * *
    for($i=1; $i<=5;$i++){
        for($j=1; $j<=$i;$j++){
            echo "* ";
        }
        echo "<br/>";
    }
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";

// 3) WAP to print a reverse star triangle pattern
// * * * *
// * * *
// * *
// *

for($i=5; $i>=1;$i--){
    for($j=$i;$j>=1;$j--){
        echo "* ";
    }
    echo "<br/>";
}
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";

// 4) WAP to print a number triangle pattern
// 1
// 1 2
// 1 2 3
// 1 2 3 4
for($i=1; $i<=5;$i++){
    for($j=1;$j<=$i;$j++){
        echo "* ";
    }
    echo "<br/>";
}

echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";

// 5) WAP to print an alphabet triangle pattern
// A
// A B
// A B C
// A B C D
for($i=1; $i<=5;$i++){
    for($j=1;$j<=$i;$j++){
        echo chr(64+$j). " ";
    }
    echo "<br/>";
}

echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
// 6) WAP to print the multiplication table from 1 to 5
// 1 2 3 4 5
// 2 4 6 8 10
for ($i = 1; $i <= 5; $i++) {
    for ($j = 1; $j <= 5; $j++) {
        echo ($i * $j) . " ";
    }
    echo "<br/>";
}
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";


for ($i = 1; $i <= 4; $i++) {
    for ($j = 1; $j <= 4; $j++) {

        if ($i == 1 || $i == 4 || $j == 1 || $j == 4) {
            echo "* ";
        } else {
            echo "&nbsp;&nbsp;&nbsp;";
        }

    }
    echo "<br/>";
}
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";

$num = 1;

for ($i = 1; $i <= 4; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo $num . " ";
        $num++;
    }
    echo "<br/>";
}
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
for ($i = 1; $i <= 4; $i++) {

    // Spaces
    for ($j = 1; $j <= 4 - $i; $j++) {
        echo "&nbsp;&nbsp;";
    }

    // Stars
    for ($k = 1; $k <= $i; $k++) {
        echo "* ";
    }

    echo "<br/>";
}
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
echo "<br/>";
for ($i = 1; $i <= 3; $i++) {

    for ($j = 1; $j <= 3; $j++) {
        echo $i . " ";
    }

    echo "<br/>";
}



?>