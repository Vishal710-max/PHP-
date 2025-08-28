<!-- Q.6. Write a PHP program which prints vowels present in string. -->

<?php
 function countVowels($str) {
    $vowels = array('a', 'e', 'i', 'o', 'u');
    $count = 0;
    for ($i = 0; $i < strlen($str); $i++) {
        $char = strtolower($str[$i]);
        if (in_array($char, $vowels)) {
            $count++;
        }
    }
    return $count;
}
$str = readline("Enter the string :");
echo "Total number of vowels: " . countVowels($str);
?> 