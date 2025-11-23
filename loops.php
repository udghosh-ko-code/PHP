<?php 

//while loop example
// $a = 1;
// while($a<=10){
//     echo $a . "Udghosh";
//     $a=$a+1;
// }


//print number from 1 to 10
// $a=1;
// while($a<=10){
//     echo $a;
//     $a = $a+1;
// }

//sum of 1st 10 natural numbers
// $num = 1;   // start from 1
// $sum = 0;   // variable to store the total

// while ($num <= 10) {
//     $sum = $sum + $num;  // add current number
//     $num = $num + 1;     // increment number
// }
// echo "The sum of first 10 natural numbers is: " . $sum;
// FACTORIAL OF A NUMBER
$num = 7;        // You can change this number
$factorial = 1;  // Initialize factorial result

$i = 1;          // Counter variable

while ($i <= $num) {
    $factorial = $factorial * $i;  // Multiply current value
    $i = $i + 1;                   // Increment counter
}

echo "The factorial of $num is: " . $factorial;


?>