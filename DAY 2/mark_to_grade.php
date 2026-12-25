<!--PHP basics: variables, arrays and control flow
Write small scripts for variables, strings, 
indexed and associative arrays, if/else, switch, loops and functions. 
Build a marks-to-grade calculator.
-->
<?php
    //Build a marks-to-grade calculator using if/else statement
    //if marks is greater than or equal to 90 then grade is A
    //if marks is greater than or equal to 80 then grade is B
    //if marks is greater than or equal to 70 then grade is C   
    //if marks is greater than or equal to 60 then grade is D       
    //if marks is less than 60 then grade is F
    $marks=70;
    if($marks>=90){
        echo "Grade A"."\n";
    }
    elseif($marks>=80){
        echo "Grade B"."\n";
    }
    elseif($marks>=70){
        echo "Grade C"."\n";
    }
    elseif($marks>=60){
        echo "Grade D"."\n";
    }
    else{
        echo "Grade F"."\n";
    }
?>