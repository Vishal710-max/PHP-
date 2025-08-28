<!-- 1. Consider a string “He was eating cake”, replace the word cake by Pizza in 
 given string by using appropriate regular expression and pattern -->

 <?php
$text = "He was eating cake";
$new_text = preg_replace('/\bcake\b/', 'Pizza', $text); echo 
$new_text;
?>

<!-- Output :He was eating Pizza -->