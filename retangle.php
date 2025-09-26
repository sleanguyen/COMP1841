<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rectangle Area</title>
</head>
<body>
<?php
    function rectangleArea($d, $r) {
        $area = $d * $r;
        return "A rectangle of width $d and height $r has an area of $area.";
    }
    echo rectangleArea(10, 56);
?>
</body>
</html>
