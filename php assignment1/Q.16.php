<!-- 16. Input an integer value in n, return the absolute difference between n and 
 10, except return double the absolute difference if n is over 10.
 e.g.
 (9) → 1
 (10) → 0
 (30) → 40 -->

<?php
$a=(int) readline("Enter the First no. :");
$diff=abs($a-10);
if ($diff<10)
    {
        print ($diff);
    }
else 
    {
        print (2*$diff);
    }
?>