<?php 
if(empty($_POST["name"]))
{
echo "String Is Invalid .. Please Enter valid String ";
}
else 
{
$name=$_POST["name"];
echo "you Entered Name is:".$name;
}
?>