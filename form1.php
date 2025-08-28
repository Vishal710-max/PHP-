<?php
      $name=$fname=$sname=$dob=$email=$add=$age=$gender=$password="";
      if ($_SERVER["REQUEST_METHOD"]=="POST")
      {
        empty($_POST["name"])?print("Name is Required :"):$name=($_POST["name"]);   
        empty($_POST["fname"])?print("Father Name is Required :"):$fname=($_POST["fname"]);
        empty($_POST["sname"])?print("Srname Name is Required :"):$sname=($_POST["sname"]);
        empty($_POST["add"])?print("Adderes is Required :"):$add=($_POST["add"]);
        empty($_POST["age"])?print("Age is Required :"):$age= ($_POST["age"]);
        empty($_POST["dob"])?print("DOB is Required :"):$dob= ($_POST["dob"]);
        empty($_POST["abc"])?print("Gender is Required :"):$gender=($_POST["abc"]);
        empty($_POST["pass"])?print("Password is Required :"):$password=($_POST["pass"]);
      }
      $email($_POST["email"]);
    echo "<h1>Student Registration:</h1>";
    echo "<p>Name of student:</p>","<u>$name</u>";
    echo "<br>";
    echo "<p>Name of father:</p>","<u>$fname</u>";
    echo "<br>";
    echo "<p>SRName of student:</p>","<u>$sname</u>";
    echo "<br>";
    echo "<p>Adderes of student:</p>","<u>$add</u>";
    echo "<br>";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo"Invalid email";
    }
    else{
      echo "<p>Email adderes of student:</p>".$_POST["email"];
      echo "<br>"; 
    }
    echo "<p>Age of student:</p>","<u>$age</u>";
    echo "<br>"; 
    echo "<p>DOB of student:</p>","<u>$dob</u>";
    echo "<br>"; 
    echo "<p>Gender of student:</p>","<u>$gender</u>";
    echo "<br>"; 
    echo "<p>Password of student:</p>","<u>$password</u>";
    echo "<p>Eligibal for the course:</p>",$_REQUEST["dropdown"];
    echo "<br>";
    if(isset($_POST['submit'])){
        $colors=$_POST['color'];
        echo"<br>You selected The subject :";
        foreach ($colors as $color){
            echo"<ul type='circle'><li>$color</li></ul>";
        }
    }
    ?>