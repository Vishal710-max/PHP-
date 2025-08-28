<!-- 7. Write a PHP program which accepts consumed units of electricity and 
 Calculate the bill according to following table.
Unit range Rate in Rs.
        1 to 100 10 per unit
        101 to 200 15 per unit
        201 to 300 20 per unit
        Above 300 25 per unit   -->
<?php
// Define variables
$consumer_name = readline("Enter your name :");
$consumer_id = (int) readline("Enter the id :");
$previous_reading = (int) readline("Enter the Previous reading :");
$current_reading = (int) readline("Enter the Current reading :");
$rate_per_unit =(int) readline("Enter the Rate :"); //Rate can be changed according to the following table :

// Calculate units consumed
$units_consumed = $current_reading - $previous_reading;

// Calculate total amount
$total_amount = $units_consumed * $rate_per_unit;

// Generate bill
echo "Electricity Bill";
echo "Consumer Name: $consumer_name\n";
echo "Consumer ID: $consumer_id\n";
echo "Units Consumed: $units_consumed\n";
echo "Rate per Unit: $rate_per_unit\n";
echo "Total Amount: $total_amount\n";
?>
