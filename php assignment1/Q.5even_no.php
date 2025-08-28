<!-- Q 5. Write a program to print even numbers between 1 to 20 in reverse order. -->
<?php
$n=(int) readline("Enter the range:");
$c=0;
for($i=$n;$i>=1;$i--)
    {
        if ($i%2==0)
            {
                // echo "Even nos. is:\n";
                echo "\t$i";
                $c++;
            }
    }
    echo "\nTotal no. of even no is :",$c;
?>