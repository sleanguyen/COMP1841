<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Date Example</title>
</head>
<body>
<?php
    $theDay = date("l");
    echo "The day is $theDay<br />";

    $theMonth = date("F");
    echo "The month is $theMonth<br />";

    $theHour = date("H");
    echo "the time is $theHour<br />";

    $t = date("H");

    if ($t < 13) {
        echo "Good morning to you!";
    }
    else {
        echo "Good afternoon to you";
    }
echo "Default timezone: " . date_default_timezone_get() . "<br>";
echo "Current time: " . date("H:i:s") . "<br>";
?>
</body>
</html>
