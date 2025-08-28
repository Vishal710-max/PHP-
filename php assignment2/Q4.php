<!-- 4. Write a PHP program to find given string is palindrome or not. -->

<?php
$str=readline ("Enter the string :");
$v=strrev($str);
strcmp($str,$v)==0?print ("Givin string is palindrome :"):print ("Givin string is not a palindrome :");
?>