<!-- 14. Write a php program to find prime numbers between 1 to 10 -->

<?php
for ($i = 1; $i <= 10; $i++) {
    $is_prime =true;
    for ($j = 2; $j < $i; $j++) {
        if ($i % $j == 0) {
            $is_prime =false;
            break;
        }
    }
    if ($is_prime && $i > 1) {
        echo "$i is a prime number\n";
    }
}
?>
