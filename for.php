<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>While Loop</title>
</head>
<body>

<?php include 'header.php'; ?>

<h2>For Loop Statement</h2>
<p>This is an For statement example. </p>
<p>Cyb reastaurant</p>
<br>

<?php
$Menu = [
    "Burger",
    "Pizza",
    "Pasta",
    "Salad",
    "Sushi",
    "Tacos",
    "Steak",
    "Ice Cream",
    "Fries",
    "Sandwich",
    "Soup",
    "Smoothie"

];

$counter = 0;

    echo "<h3>Menu Items:</h3>";
for ($a = 0; $a <= 10; $a++) {
    echo "<p>Item: ". $Menu[$a] . " <br></p>";
}
?>

<?php include 'footer.php'; ?>

</body>
</html>
