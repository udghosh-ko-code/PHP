<?php

$marks = [ // outer array
    "Krishna" => [ // inner array for Krishna
        "Math"    => 99,
        "Science" => 80,
        "Social"  => 22,
    ],
    "Modi" => [ // inner array for Modi
        "PHYSICS"   => 22,
        "CHEMISTRY" => 99,
        "Account"   => 90,
    ],
];
// Loop  outer array (students)
foreach($marks as $key => $val){ 
    // $key = "Krishna" or "Modi"
    // $val = inner array (subjects + marks)

    echo "Name: $key<br>";

    // Loop through inner array (subjects)
    foreach($val as $subject => $score){ 
        // $subject = "Math", "Science", etc.
        // $score   = numeric marks
        echo "$subject : $score<br>";
    }
    echo "<br>";
}

?>
