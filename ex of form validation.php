<html>
  <head><title>ex of form</title>
    <style>
    .error{
      color:red;
    }
    .container {
      max-width: 400px;
      margin: 0 auto;
      padding: 20px;
      background-color:rgb(255, 149, 0);
      border-radius: 5px;
    }
   </style>
   </head>
    <body>
    <form method="post"action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
      <div class="container">
      <marquee><h1>student regestration</h1></marquee>
      name:  <input type="text" name="name"placeholder="enter the first name"><br><br>
      father name:  <input type="text"name="fname"placeholder="enter the middal name"><br><br>
      srname:  <input type="text"name="sname"placeholder="enter the last name"><br><br>
      age :  <input type="number"name="age"placeholder="Enter the age:"><br><br>
      adderes:  <input type="textarea"rows="5"cols="4"name="add"placeholder="Enter the Adderes:"><br><br>
      DOB :  <input type="date"name="dob"><br><br>
      password :  <input type="password"name="pass"placeholder="Enter the password:"><br><br>
      <h3>Choice the Gender</h3>
      male :  <input type="radio"name="abc">
      female :  <input type="radio"name="abc"><br><br>
      <h3>Select the course:</h3>
      <select name="dropdown">
      <option value="course">course</option>        
        <option value="BSC">BSC</option>
        <option value="BCA">BCA</option>
        <option value="BA">BA</option>
        <option value="Bcom">Bcom</option>
      </select><br><br>
      <h2>choice the subject :</h2><br>
      math :  <input type="checkbox"name="math">
      bio :  <input type="checkbox"name="math1"><br><br>
      chemisetry :  <input type="checkbox"name="math">
      physcis :  <input type="checkbox"name="math"><br>
      <br><input type="submit"><br><br>
       <button>reset</button>
      <a href="list.html">click</a>
    </form>
    </div>
    <?php
      $name=$fname=$sname=$email=$dob=$age=$gender=$password="";
      if ($_SERVER["REQUEST_METHOD"]=="POST")
      {
        empty($_POST["name"])?print("Name is Required :"):$name=test_input($_POST["name"]);
        empty($_POST["fname"])?print("Father Name is Required :"):$fname=test_input($_POST["fname"]);
        empty($_POST["sname"])?print("Srname Name is Required :"):$sname=test_input($_POST["sname"]);
        empty($_POST["age"])?print("Age is Required :"):$age=test_input($_POST["age"]);
        empty($_POST["add"])?print("Adderes is Required :"):$email=test_input($_POST["add"]);
        empty($_POST["dob"])?print("DOB is Required :"):$dob=($_POST["dob"]);
        empty($_POST["abc"])?print("Gender is Required :"):$gender=test_input($_POST["abc"]);
        empty($_POST["pass"])?print("Password is Required :"):$password=test_input($_POST["pass"]);
      }
    
    function test_input($data){
      $data=trim($data);
      $data=stripslashes($data);
      $data=htmlspecialchars($data);
      return $data;
    }

    echo "<h1>Student Registration:</h1>";
    echo "<p>Name of student:</p>","<u>$name</u>";
    echo "<br>";
    echo "<p>Name of father:</p>","<u>$fname</u>";
    echo "<br>";
    echo "<p>SRName of student:</p>","<u>$sname</u>";
    echo "<br>";
    echo "<p>Age of student:</p>","<u>$age</u>";
    echo "<br>"; 
    echo "<p>Adderes of student:</p>","<u>$email</u>";
    echo "<br>";
    echo "<p>DOB :</p>","<u>$dob</u>";
    echo "<p>Gender of student :</p>","<u>$gender</u>";
    echo "<p>Password of student:</p>","<u>$password</u>";
    ?>
  </body>
</html>