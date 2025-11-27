<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>If Else</title>
</head>


<body>
<?php include 'header.php'; ?>

<h2>IF ELSE Statement</h2>
<p>This is an IF Else statement example. </p>
<p>This Checks if the Item is Available for purchase </p>
<p>The item is a RTX 5090 </p>
<p>Thus the result is:</p>
<br>


<?php
$item = "RTX 5090";




if ($item == "RTX 4090") {
    echo "<p>RTX 4090 is available to purchase</p>";
}
else {
    echo "<p>$item is out of stock</p>";
}
?>



<?php include 'footer.php'; ?>
</body>
</html>
