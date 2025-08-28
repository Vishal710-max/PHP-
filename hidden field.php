<?php
if ($_SERVER["REQUEST_METHOD"]=="POST")
{
echo "Name :".$_POST ["fname"];
echo "<br>Password :".$_POST ["fpassword"];
echo "Hidden :".$_POST['h']; //it can not show in browser at the last it  will be add with result  
}
?>