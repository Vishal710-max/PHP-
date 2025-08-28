<!-- 12. Write a program where a variable cannot be accessed outside of function -->

<?php
function test ()
    {
        $a=10;
        echo "\nVarible a inside function is $a";
    }
    test();
?>