<!--PHP basics: variables, arrays and control flow
Write small scripts for variables, strings, 
indexed and associative arrays, if/else, switch, loops and functions. 
Build a marks-to-grade calculator.
-->
<?php
    //loop statement is used to execute a block of code repeatedly until a certain condition is met

    //while loop is used to execute a block of code as long as a specified condition is true
    $i=1;
    while($i<=10){
        echo $i."\n";
        $i++;
    }

    //for loop is used to execute a block of code a specified number of times
    //for loop has three parts: initialization, condition and increment/decrement
    //It is used when you know how many times you want to execute the code
    //for(initialization,condition,increment){ // code }

    for($i=1;$i<=10;$i++){
        echo $i."\n";
    }

    //do while loop is used to execute a block of code at least once, and then repeatedly execute the block as long as a specified condition is true
    $i=1;
    do{
        echo $i."\n";
        $i++;
    }while($i<=10); 

    //foreach loop is used to iterate over arrays and objects
    $a = ['101','102','103','104'];
    foreach($a as $value){
        echo $value."\n";
    }

?>