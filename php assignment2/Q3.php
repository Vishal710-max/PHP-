<!-- 3. Write a PHP program to demonstrate function with default argument. -->

<?php
function abc ($a=10,$b=20) //passing the default values toa funaction :
    {
        echo "\nAddition of 2 nos. is :".$a+$b;
    }
abc ();
abc (10);
abc (100,200)
?>