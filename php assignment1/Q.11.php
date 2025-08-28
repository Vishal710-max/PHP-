<!-- 11. Write a php program in which a variable can’t change it’s value during 
 execution of program. -->

<?php
define ("pi",3.14);
echo pi;
$a=pi*12;
echo "\n$a\n";
echo pi;
?>