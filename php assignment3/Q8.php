<?php
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
 $hidden = $_POST['h'];
 echo "Hidden: ".$hidden;
 }
?> 