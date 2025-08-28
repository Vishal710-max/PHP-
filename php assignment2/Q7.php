<!-- 7. Write a PHP program to demonstrate str_replace() function. -->

<?php
$str=readline ("Enter the string :");
echo "\noriginal string :",$str;
$m=readline ("\nEnter the part which you replace :");
$n=readline ("\n\nEnter the new part :");
$v=str_replace("$m","$n",$str);
echo "\nString after replacing :",$v;
?>