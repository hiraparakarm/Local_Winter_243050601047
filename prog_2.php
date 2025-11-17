<?php
//program 2:Write a PHP program to demonstrate the use of Decision making control structures using-
// a. If statement

$num = 10;

if ($num > 5) {
    echo "The number is greater than 5.";
}


//(b)if else statment

$number = 5;

if ($number >= 6) {
    echo "The number is greater than 5.";
} else {
    echo "The number is  less.";
}
 
//(c)switch statment

$day = "Tuesday";

switch ($day) {
    case "Monday":
        echo "Today is Monday.";
        break;
    case "Tuesday":
        echo "Today is Tuesday.";
        break;
    case "Wednesday":
        echo "Today is Wednesday.";
        break;
    default:
        echo "It's some other day.";
        break;
}
?>







