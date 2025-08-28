<!-- . Consider a string "Matches a single digit between 0 and 9", find total 
 number of digits present in string. -->

 <?php
$text = "Matches a single digit between 0 and 9";
preg_match_all('/\d/', $text, $matches);
$total_digits = count($matches[0]);
echo "Total number of digits: " . $total_digits;
?>
 