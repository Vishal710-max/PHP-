<!-- input.php -->
<?php

// Define variables
$consumer_name = "Jane Doe";
$consumer_id = "789012";
$previous_reading = 1000;
$current_reading = 1500;
$rate_per_unit = 12;

// Calculate units consumed
$units_consumed = $current_reading - $previous_reading;

// Calculate total amount
$total_amount = $units_consumed * $rate_per_unit;

// Generate bill
echo "<h1>Electricity Bill</h1>";
echo "<table border='5' cellpadding='10' cellspasing='10' align='center' bgcolor='blue'>";
echo "<tr><th>Consumer Details</th><th>Values</th></tr>";
echo "<tr><td>Consumer Name</td><td>$consumer_name</td></tr>";
echo "<tr><td>Consumer ID</td><td>$consumer_id</td></tr>";
echo "<tr><td>Previous Reading</td><td>$previous_reading</td></tr>";
echo "<tr><td>Current Reading</td><td>$current_reading</td></tr>";
echo "<tr><td>Units Consumed</td><td>$units_consumed</td></tr>";
echo "<tr><td>Rate per Unit</td><td>$rate_per_unit</td></tr>";
echo "<tr><td>Total Amount</td><td>$total_amount</td></tr>";
echo "</table>";
?>