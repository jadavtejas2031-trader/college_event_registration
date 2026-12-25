<!--PHP basics: variables, arrays and control flow
Write small scripts for variables, strings, 
indexed and associative arrays, if/else, switch, loops and functions. 
Build a marks-to-grade calculator.
-->
<?php
    //Array store a multiple value of same data types with their index which is start from 0 
    echo "Single Dimension Array (Indexed array) :-"."\n";
    $student= array('TEJAS','BHAUTIK','DARSHAN','YASH','RAM');
    print_r($student);
    foreach($student as $value){
        echo $value."\n";
    }
    // where $student is the variable name and $value is the value of array which is stored in $student

    echo "Associative Array"."\n";
    //associative array store a multiple value of same data types with their index which is start from 0
    $student = array(
        "registration_id"=>101,
        "student_name"=>"JADAV TEJAS",
        "email"=>"tejas@gmail.com",
        "event"=>"coding competition",
        "status"=>"registered"
    );

    foreach($student as $key=>$value){
        echo $key." = ".$value."\n";
    }
    // where $student is the variable name and $key is the index of array which is stored in $student and $value is the value of array which is stored in $student
    
    // multidimension array
    // A multi dimension array store one or more arrays inside another array
    echo "Multi Dimension Array"."\n";
    $registration = array(
        array("registration_id"=>101,
                "student_name"=>"JADAV TEJAS",
                "email"=>"tejas@gmail.com",
                "event"=>"coding competition",
                "status"=>"registered"),
     array(
        "registration_id"=>102,
        "student_name"=>"BHAUTIK JADAV",
        "email"=>"bhautik1@gmail.com",
        "event"=>"dance competition",
        "status"=>"registered")
    );
    print_r($registration);

    foreach($registration as $value){
        foreach($value as $key=>$val){
            echo $key." = ".$val."\n";
        }
    }
?>