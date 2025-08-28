<!-- 2. Write a PHP program to demonstrate two parameter passing techniques -->

 <?php

 // Function to demonstrate pass-by-value
 function pass_by_value($x) {
     $x = $x + 10;
     echo "Inside pass_by_value: $x\n";
 }

 $a = 5;
 echo "Before pass_by_value: $a\n";
 pass_by_value($a);
 echo "After pass_by_value: $a\n";
 
 // Function to demonstrate pass-by-reference
 function pass_by_reference(&$x) {
     $x = $x + 10;
     echo "Inside pass_by_reference: $x\n";
 }
 
 $b = 5;
 echo "Before pass_by_reference: $b\n";
 pass_by_reference($b);
 echo "After pass_by_reference: $b\n";
 
 
 
 /*Output:
 
 Before pass_by_value: 5
 Inside pass_by_value: 15
 After pass_by_value: 5
 Before pass_by_reference: 5
 Inside pass_by_reference: 15
 After pass_by_reference: 15*/
 
?>