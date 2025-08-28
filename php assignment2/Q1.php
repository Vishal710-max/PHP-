<!-- 1. Write a PHP function to find given number is Armstrong or not. -->

<?php
$n=(int) readline ("Enter the no. :");
$s=0;
$t=$n;
while ($n!=0)
    {
        $r=$n%10;
        $s=$s+pow($r,3);
        $n=floor($n/10);
    }
($s==$t)?print ("$t is an armstrong :"):print ("$t is an not a armstrong no. :");
?>