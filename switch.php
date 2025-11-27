<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Switch</title>
</head>
<body>


<?php include 'header.php'; ?>
<h2>SWITCH Statement</h2>
<p>This is an Switch statement example. </p>
<p>It give the Quote of the day! </p>
<p>Today: 27/11/2025 (Thursday) </p>
<p></p></p>
<?php
$day = "Thursday";

switch ($day) {
    case "Monday":
        echo "<p>Lunes na. Oras na para mag-udyok at gawin ang mga pangarap at layunin. Tara na!</p>";
        break;
    case "Tuesday":
        echo "<p>Ang pinakamahusay na paghahanda para sa mabuting gawa bukas ay ang paggawa ng mabuting gawa ngayon.</p>";
        break;
    case "Wednesday":
        echo "<p>Kada semplang... Pagpag, bangon, sugod lang.</p>";
        break;
    case "Thursday":
        echo "<p>indi sapat ang galing kung walang sipag.</p>";
        break;
    case "friday":
        echo "<p>Ang kasiyahan ay nakasalalay sa pagsisikap, hindi sa pagkamit; ang buong pagsisikap ay ganap na tagumpay.</p>";
        break;
    default:
        echo "<p>Mali ya ing input mo boi</p>";
}
?>

<?php include 'footer.php'; ?>

</body>
</html>
