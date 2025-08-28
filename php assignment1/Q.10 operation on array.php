<!-- 10. Write a PHP program to perform following operations on array
a) find length b) reverse an array c) search specific valu -->
<?php
$arr=array(12,34,56,78,90);
$length=count($arr);
echo "\nLength of an array :$length";
$reverse=array_reverse($arr);
echo "\nReversed array is :";
print_r($reverse);
$search=(int) readline("\nEnter the Element which wants to find out frome given seq.");
(in_array($search,$arr))?print("\nElement $search is present in array :"):print("Element $search is not present in array :");
?>