<!--PHP basics: variables, arrays and control flow
Write small scripts for variables, strings, 
indexed and associative arrays, if/else, switch, loops and functions. 
Build a marks-to-grade calculator.
-->
<?php
    // variable means its a storage of any value or data
    //integer
    echo "DATA TYPE :- "."\n";

    $available_seats=10;
    echo $available_seats." = ";echo gettype($available_seats)."\n";
    
    // string store a sequence of character php support single and double quote and for string concatenation used . 
    $s="STRING VARIABLE";
    echo $s." = ";echo gettype($s)."\n";

    $f=3.14;
    echo $f." = ";  echo gettype($f)."\n";

    // boolean has only two value true and false 
    $bool= true;
    echo gettype($bool)."\n";
    
?>