<?php
//Write a PHP program to demonstrate the use of Looping structures using-
//(a) While statement

$num = 1;
 echo "while loop<br>";
while ($num <= 5) {
    echo "number is: " . $num . "<br><br>";
    $num++;
}

//(b)do while

 echo "do while loop<br>";

$i = 1;

do {
    echo "Count is: $i <br> <br>" ; 
    $i++;
} while ($i <= 5);

//c) For statement
 echo "for loop<br>";
for ($j = 1; $j <= 5; $j++) {
    echo "number: $j <br><br>";
}

?>

