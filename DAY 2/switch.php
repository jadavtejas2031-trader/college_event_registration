<!--PHP basics: variables, arrays and control flow
Write small scripts for variables, strings, 
indexed and associative arrays, if/else, switch, loops and functions. 
Build a marks-to-grade calculator.
-->
<?php
    //switch statement is used to perform different actions based on different conditions
    $status="Approved";
    switch($status){
        case "Approved":
            echo "Registration successfull";
            break;
        case "Rejected":
            echo "Registration failed";
            break;
        default:
            echo "Invalid status";
    }
?>
