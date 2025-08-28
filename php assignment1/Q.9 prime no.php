<!-- 9. Write a PHP program to find number is prime or not -->
<?php
$num=(int) readline("Enter the no :");
$k=0;
$i=1; 
while ($i<=$num)
    {
        if ($num%$i==0)
            {
                $k++;
            }
            $i++;
    }
($k==2)?print ("no. is prime :"):print("no. is not a prime :");
?>