<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>If</title>


</p>
</head>
<body>
<?php include 'header.php'; ?>

<h2>IF Statement</h2>

<p>This is an IF statement example. </p>
<p>This Checks if the User is Allowed to Vote or not </p>
<p>The Age is set to 18: </p>
<p>Thus the result is </p>
<br>
<?php

    $Age = 18;
    if ($Age >= "18") {
        echo "<p>You are Allowed to vote</p>";
    }
    else {
        echo "<p>$Age you are under Age</p>";
    }
    ?>



<?php include 'footer.php'; ?>
</body>
</html>
