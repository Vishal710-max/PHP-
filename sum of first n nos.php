<?php
function abc ($n)
    {
        return(($n==0))?(0):($n + abc($n-1));
    }
$n1=(int) readline("Enter the no. :");
$v=abc($n1);
echo "$v";
?>