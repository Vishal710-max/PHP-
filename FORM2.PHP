<!-- PHP Form Handler (FORM.php) -->

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = validate_input($_POST["name"]);
  $fname = validate_input($_POST["fname"]);
  $sname = validate_input($_POST["sname"]);
  $add = validate_input($_POST["add"]);
  $dob = validate_input($_POST["dob"]);
  $age = validate_input($_POST["age"]);
  $password = validate_input($_POST["pass"]);
  $gender = validate_input($_POST["abc"]);
  $email = validate_input($_POST["email"]);
  $phone = validate_input($_POST["phone"]);
    
  $errors = array();
  if (empty($name)) {
    $errors[] = "Name is required";
  }
  if (empty($fname)) {
    $errors[] = "Father's Name is required";
  }
  if (empty($sname)) {
    $errors[] = "SRName is required";
  }
  if (!preg_match("/^[a-zA-Z]*$/",$name)){
      $errors[]="Enter only the character here $name...";
  }
  if (!preg_match("/^[a-zA-Z]*$/",$fname)){
    $errors[]="Enter only the character here $fname...";
}
if (!preg_match("/^[a-zA-Z]*$/",$sname)){
  $errors[]="Enter only the character here $sname...";
}
  if (!preg_match("/^[0-9]{2}$/", $age)) {
    $errors[] = "Age is required";
  }
  if (empty($add)) {
    $errors[] = "Adderes is required";
  }
  if (!preg_match("/^[a-zA-Z]*$/",$add)){
    $errors[]="Enter only the character here $add...";
}
  if (empty($dob)) {
    $errors[] = "Date of Birth is required";
  }
  if (empty($gender)) {
    $errors[] = "Gender is required";
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email";
  }
  if (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors[] = "Invalid phone number,please Enter exact 10 Digit";
  }
  if (!preg_match("/^[0-9]{6}$/", $password)) {
    $errors[] = "Incorrect Password,please Enter at lest 6 Digit";
  }
  // Display errors or process form
  if (count($errors) > 0) {
    display_errors($errors);
  } else {

    echo "<h1>Congratulation for Succesful Addmission </h1>";
    echo "<p>Name of student:</p>","<u>$name</u>";
    echo "<br>";
    echo "<p>Name of father:</p>","<u>$fname</u>";
    echo "<br>";
    echo "<p>SRName of student:</p>","<u>$sname</u>";
    echo "<br>";
    echo "<p>Age of student:</p>","<u>$age</u>";
    echo "<br>";
    echo "<p>Adderes of student:</p>","<u>$add</u>";
    echo "<br>";
    echo "<p>DOB of student:</p>","<u>$dob</u>";
    echo "<br>"; 
    echo "<p>Email adderes of student:</p>","<u>$email</u>";
    echo "<br>";
    echo "<p>Password of student:</p>","<u>$password</u>";
    echo "<br>";
    echo "<p>Mobile no. of student :</p>","<u>$phone</u>";
    echo "<br>";
    echo "<p>Gender of student :</p>","<u>$gender</u>";
    echo "<br>";
    echo "<p>Eligibal for the course:</p>",$_REQUEST["dropdown"];
    echo "<br>";
    if(isset($_POST['submit'])){
        $colors=$_POST['color'];
        echo"<br>You selected The subject :";
        foreach ($colors as $color){
            echo"<ul type='circle'><li>$color</li></ul>";
        }
    }
  }
}

// Validate input function
function validate_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}

// Display errors function
function display_errors($errors) {
  echo "<ul>";
  foreach ($errors as $error) {
    echo "<li>$error</li>";
  }
  echo "</ul>";
}
?>