<!-- Q 2. Write a PHP program to access global variable within a function body. -->
<?php
$a=10;
$b=20;
function abc()
    {
        global $a,$b;
        echo "\naddition is :",$a+$b;
    }
abc();
?>