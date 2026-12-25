<!--PHP basics: variables, arrays and control flow
Write small scripts for variables, strings, 
indexed and associative arrays, if/else, switch, loops and functions. 
Build a marks-to-grade calculator.
-->
<?php
    // if/else is a conditional statement.
    // If the condition is true, the if block executes; otherwise, the else block executes.
echo "Simple if :- "."\n";
$available_seat=100;
if($available_seat>0){
    echo "event registration open"."\n";
}

echo "If/Else :-"."\n";
$status = "Approved";
    if($status=="Approved"){
        echo "Registration successful"."\n";
    }
    else{
        echo "Registration failed."."\n";
    }

echo "IF/ELSEIF/ELSE :- "."\n";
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

echo "Nested If :- "."\n";
    $age=18;
    $fees_paid=true;
    if($age>=18){
        if($fees_paid==true){
            echo "Registration successful"."\n";
        }
        else{
            echo "Please pay event fees"."\n";
        }
    }
    else{
        echo "You are not eligible for event registration"."\n";
    }

