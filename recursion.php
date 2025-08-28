<?php
function abc ($n)
    {
        /*if(($n==1 || $n==0))
        {
            return (1);
        }else{
            return($n*abc($n-1));
            }*/
        return(($n==1 || $n==0))?(1):($n*abc($n-1));
    }
$n1=(int) readline("Enter the no. :");
$v=abc($n1);
echo "$v";
?>