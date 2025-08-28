<!-- 8. Consider a string “Solapur”, write a program to extract “pur” from given string. -->

<?php
$str=readline ("Enter the string :");
$extract=substr($str,-3);  //substr(string $string, int $offset, ?int $length):
echo "Extracted string is as follows :",$extract;
//$extract1=substr($str,0,-3);  //offset can indicate starting point from where we can extract the string (either positive or negative):
//echo "\n$extract1";
?>