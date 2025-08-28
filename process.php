<!-- PHP Form Handler (process.php) -->

<?php
// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Validate input data
  $name = validate_input($_POST["name"]);
  $email = validate_input($_POST["email"]);
  $phone = validate_input($_POST["phone"]);
  $message = validate_input($_POST["message"]);

  // Check for errors
  $errors = array();
  if (empty($name)) {
    $errors[] = "Name is required";
  }
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email";
  }
  if (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors[] = "Invalid phone number";
  }
  if (empty($message)) {
    $errors[] = "Message is required";
  }

  // Display errors or process form
  if (count($errors) > 0) {
    display_errors($errors);
  } else {
    process_form($name, $email, $phone, $message);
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

// Process form function
function process_form($name, $email, $phone, $message) {
  // Send email or store data in database
  echo "Thank you, $name! Your message has been sent.";
  // mail("your_email@example.com", "Contact Form Submission", "Name: $name\nEmail: $email\nPhone: $phone\nMessage: $message");
}
?>