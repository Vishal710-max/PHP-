<!-- 3. Write a PHP program of regular expression to show use of preg_split() 
 Function. -->
 <?php
$text = "apple,banana;orange:grape";
$pattern = '/[,:;]/';
$fruits_array = preg_split($pattern, $text); print_r($fruits_array);
?>
