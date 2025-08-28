<!-- Q 3. Write a PHP program to demonstrate static variable -->
<?php
function test()
    {
        static $a=10;
        echo "\n$a";
        $a+=10;
    }
test();
test();
test();
?>