<!-- 15. Input two integer values from user and print their sum. Unless the two 
 values are the same, then print double their sum.
 e.g. 
 (1, 2) → 3
 (3, 2) → 5
 (2, 2) →8 -->


<?php
$a=(int) readline("Enter the  First no. :");
$b=(int) readline("Enter the Second no. :");
$diff=$a+$b;
if ($a!=$b)
    {
        print ($diff);
    }
else 
    {
        print (2*$diff);
    }
?>