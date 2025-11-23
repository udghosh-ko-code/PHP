<?php
// $x=12;
// if($x>55){
//     echo"$x is greater";
// }else{
//     echo"$x is smaller";
// }


// $age = 17;

// if ($age >= 18) {
//     echo "Eligible to vote";
// } elseif ($age > 0 && $age < 18) {
//     echo "Not eligible to vote";
// } else {
//     echo "Invalid age";
// }


// $per = 80;

// if ($per >= 90 && $per <= 100) {
//     echo "1st Division";
// } elseif ($per >= 75 && $per < 90) {
//     echo "2nd Division";
// } elseif ($per >= 60 && $per < 75) {
//     echo "3rd Division";
// } else {
//     echo "Fail";
// }


//SWITCH STATEMEMT
// $day = 5;
// switch($day){
//     case 1:
//         echo"Today is sunday";
//         break;
//     case 2:
//         echo"Today is monday";
//         break;
//     case 3:
//         echo"Today is tuesday";
//         break;
//     case 4:
//         echo"today is wednesday";
//         break;
//     case 5:
//         echo"Today is thursday";
//         break;
//     case 6:
//         echo"today is friday";
//         break;
//     default;

// }


// $a= 10;
// $b= 16;
// $op = "-";
// switch($op){
//     case "+":
//         echo $a+$b;
//         break;
//     case "-":
//         echo $a-$b;
//         break;
//         default;
//         echo "Invalid Operator";
// }
$month = 11; // Example: 1 = January, 2 = February, ..., 12 = December

switch ($month) {
    case 1:
    case 3:
    case 5:
    case 7:
    case 8:
    case 10:
    case 12:
        echo "31 days";
        break;

    case 4:
    case 6:
    case 9:
    case 11:
        echo "30 days";
        break;

    case 2:
        echo "28 days";
        break;

    default:
        echo "Invalid month";
}
?>