<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>While Loop</title>
</head>
<body>

<?php include 'header.php'; ?>

<h2>WHILE Loop Statement</h2>
<p>This is an While statement example. </p>
<p>It Shows the list of Students in a Class </p>
<p>CYB201 Students:</p>
<br>

<?php
$Students = [
    "John lloyd",
    "Rainier santos",
    "Clarence Reyes",
    "Juan Dela Cruz",
    "Leonardo da Vinci",
    "Galileo Galilei",
    "Isaac Newton",
    "Nikola Tesla",
    "Albert Einstein",
    "Marie Curie",
    "Charles Darwin",
    "Stephen Hawking"
];

$counter = 0;

while ($counter < count($Students)) {
    echo "<p> ". "Student No: " . $counter+1 . "                Name: " . $Students[$counter] . "</p>";
    $counter++;
}
?>

<?php include 'footer.php'; ?>

</body>
</html>
