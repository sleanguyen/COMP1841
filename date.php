<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Month Check</title>
</head>
<body>
<?php
    $theMonth = date("F");

    if ($theMonth == "August") {
        echo "It's August, so it's really hot.";
    } else {
        echo "Not August, so at least not in the peak of the heat.";
    }
?>
</body>
</html>
