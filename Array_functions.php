<?php
// $food = [
//     "fruits" => ["apple", "banana", "orange"],
//     "vegetable" => ["Saag", "tomato", "brinjal"]
// ];

// echo count($food["fruits"]);//counts internal array values of fruits.
// echo count($food["vegetable"]);//counts vegetables. 

//2. in_array:Check if value exist in an array
//eg
// $a=array("Aman", "Sushil", "Ishan", "sulav", "NIkesh");
// if(in_array("Aman", $a)){
    
//     echo"fOUND SUCCESSFULLY";


// }else{
//     echo "Not found";
// }

// //3. array_search
// $a = array("Food", "Drinks", "Cold", "beer");
// echo array_search("Cold", $a);//returns index cause its index array

//Array_search for associative array 
// $a = array(
//     "Ram"=>"Sita",
//     "Hari"=>"Gita",
//     "Shyam"=>"Phulmaya"
// );
// echo array_search("Sita",$a);//it returns key cause its associative array

//4. PUSH() AND POP()
// $name= array("Ram", "shyam", "sita", "geeta");
// array_pop($name); //removes last value i.e geeta
// array_push($name, "Ashish");//add ashish at last 
// print_r($name);

//5. Array_shift() and array_unshift()
// $name = ["Ram", "Shyam", "Hari", "Geeta"];
// array_shift($name); // removes the 1st index value 
// array_unshift($name, "SHIVA"); // ADD VALUE AT 1ST INDEX
// print_r($name);

//6. Array Merge :
// $fruits= ['a'=>"Orange", 'b'=>"Banana", 'c'=>"Apple"];
// $vegetable = ['d'=>"PEA", 'b'=>"Tomato", 'f'=>"Cauliflower"];
// $color = ['d'=>"Red", 'a'=>"blue", 'b'=>"Green"];
// $arr=array_merge_recursive($fruits, $vegetable, $color); // the recursive will create the array of the commo keys.
// print_r($arr);
//OUTPUT: FOR MORE CLEAR UNDERSTANDING
// Array
// (
//     [a] => Array
//         (
//             [0] => Orange
//             [1] => blue
//         )

//     [b] => Array
//         (
//             [0] => Banana
//             [1] => Tomato
//             [2] => Green
//         )

//     [c] => Apple
//     [d] => Array
//         (
//             [0] => PEA
//             [1] => Red
//         )

//     [f] => Cauliflower
// )

//7.IMPLODE/EXPLODE
// $a = "Hello,How are you?";
// $arr=explode(" ",$a, -1);
// print_r($arr);
// //Array
// (
//     [0] => Hello,How
//     [1] => are
// )
//7.1 IMPLODE
// $arr= array("Hello" , "How ", 5, "are", "you");
// $str = implode(" ",$arr);
// echo $str;


 //8. Array_key_exists
 //eg
//  $array = ["ccc"=>"udghosh", "eee"=>22, "dob"=>2022/01/11];
//  if(array_key_exists("name", $array)){
//     echo "name exists";
//  }else{
//     echo "it doesn't exist";
//  }

//9.array_values 
// $user = ["name" => "Ali", "age" => 22];

// $values = array_values($user);
// print_r($values);


//10.array_keys
// $user = ["name" => "Ali", "age" => 22];

// $keys = array_keys($user);
// print_r($keys);

//11.array_filter()

?>

