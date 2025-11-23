<?php 

// for exmple
// function sum($a,$b){
//     echo $a+$b;
// }
// sum(4,8);
// sum(100,200);
// example 2

// function hello($ffname,$llname){
//     echo $ffname." ".$llname;
// }
// hello("Udghosh","Mainali");
// hello("Bill", "Gates");

// default value in function

// function multiply($a=10, $b=9){ //default values in parameters
//     echo $a*$b;
// }
// multiply();

// PRACTICE QUESTIONS:
//1. Create a function that takes a message and prints it with “!!!”.
// function greet($hello){
//     echo $hello. "!!!";

// }
// greet($hello);

//2. Create a function that takes a number and prints if it is even or odd.
// function checkNum($a){
//     if ($a%2==0){
//         echo "Even";
//     }else echo"odd";
// }
// checkNum(7);

//12. Create a function that takes two strings and prints whether they are the same or different.
function too($msg1, $msg2){
    if($msg1==$msg2){
        echo"They are same";
    }
    else{
        echo"They are different";
    }
}
 too("Hello", "Msg");
?>

