<?php
$numbers = [16, 25, 12, 30, 17, 38, 41, 23, 22, 60, 44, 57, 10];


$counter = 0;
$sum = 0;

foreach ($numbers as $number) {
    if($number % 2 == 0) {
        $sum += $number;
        $counter++;
    }
}

echo $sum/$counter;
?>