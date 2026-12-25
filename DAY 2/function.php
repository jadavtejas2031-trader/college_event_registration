<!--PHP basics: variables, arrays and control flow
Write small scripts for variables, strings, 
indexed and associative arrays, if/else, switch, loops and functions. 
Build a marks-to-grade calculator.
-->
<?php
    //function is a block of code that can be reused multiple times in a program
    //function is defined using the function keyword, followed by the function name and a set of parentheses that may contain parameters
    //function can return a value using the return keyword
    //function can be called using the function name followed by a set of parentheses that may contain arguments
    //with arguments,without return value
    //with return value,without arguments
    //with arguments,with return value
    //without arguments,without return value

    echo "with arguments,without return value :- "."\n";
    function welcome($name) {
        echo "Welcome , $name!\n";
    }
    welcome("Tejas");

    echo "with argument,with return value :- "."\n";
    function add($a,$b) {
        return $a+$b;
    }
    echo add(5,10)."\n";

    echo "without argument,with return value :- "."\n";
    function getPi() {
        return 3.14;
    }
    echo getPi()."\n";

    echo "without argument,without return value :- "."\n";
    function hello() {
        echo "Hello tejas!\n";
    }
    hello();

?>