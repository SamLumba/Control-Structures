<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Match</title>
</head>

<body>
<?php include 'header.php'; ?>

<h2>MATCH Example</h2>
<p>This is an MATCH statement example. </p>
<p>This Checks the Variable option to show the tution fee Yearly for each students</p>
<p>Option: CyberSecurity</p>

<?php
$option = "CyberSecurity";
   echo "<p>Your tution Yearly for the course $option is:</p>";
   echo "<br>";
$category = match($option) {
    "ComputerScience"       => "Tuition Fee: $56,000",
    "NetworkAdministration" => "Tuition Fee: $55,500",
    "WebDevelopment"        => "Tuition Fee: $57,000",
    "CyberSecurity"         => "Tuition Fee: $60,000",
    default              => "invalid Course is inputted",
};

echo "<p>$category</p>";
?>

<?php include 'footer.php'; ?>

</body>
</html>
