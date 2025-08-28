<!-- 13. Write a php program to apply,
 a) all logical operators b) all bitwise operators
 on any two operands -->

<?php 
echo "\nLogiacal operator :\n";
$a=(int) readline("Enter the First no. :");
$b=(int) readline("\nEnter the Second no. :");

echo "\nLogiacal  AND operator :";
($a<$b && $b=100)?print ("condiation satisfied :"):print ("condiation is not satisfied :");

echo "\nLogiacal  OR operator :";
($a<=$b || $b=100)?print ("condiation satisfied :"):print ("condiation is not satisfied :");

echo "\nLogiacal  XOR operator :";
($a<$b xor $b=100)?print ("condiation satisfied :"):print ("condiation is not satisfied :");

echo "\nLogiacal  NOT operator :";
(!$a)?print ("condiation satisfied :"):print ("condiation is not satisfied :");

echo "Bitwise operator :";
$a1=(int) readline("\nEnter the First no. :");
$b1=(int) readline("\nEnter the Second no. :");

echo "\nBitwise AND operator :";
$c=$a1&$b1;
echo "\nResult :$c";

echo "\nBitwise OR operator";
$c=$a1|$b1;
echo "\nResult :".$c;

echo "\nBitwise left shift operator :";
$c=$a1<<$b1;
echo "\nResult :".$c;

echo "\nBitwise right operator :";
$c=$a1>>$b1;
echo "\nResult :".$c;

echo "\nBitwise NOT operator :";
echo ~$a1;
?>