<!-- 10. Write a PHP program to count number of words present in string -->


<?php
$str=readline ("Enter the string :");
$count=str_word_count($str); //str_word_count("name of string") inbuilt function in php used to find Total no. of words from enterd string : 
echo "Number of words present in givin string is :",$count;
?>