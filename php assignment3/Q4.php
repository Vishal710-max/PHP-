<!-- 4. Consider an array $city = array("Pune", "Solapur","sangli", "kolhapur"); , match 
 array elements in case insensitive manner which starts with character s. (Use 
 preg_grep() function) . -->

 <?php
$city = array("Pune", "Solapur", "sangli", "kolhapur");
$pattern = '/^s/i';
$matching_cities = preg_grep($pattern, $city);
print_r($matching_cities);
?>