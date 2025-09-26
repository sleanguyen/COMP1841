<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Data Types</title>
</head>
<body>
<?php
    $myString = "This is a string";
    $myInt = 56;
    $myNull = NULL;
    $myFloat = 6.23;

    echo "String data is: $myString <br />";
    echo "Integer data is: $myInt <br />";
    echo "Null data is: $myNull <br />";
    echo "Floating Point data is: $myFloat <br />";
    echo "she said, \"how are you?\"";
function tester()
{
    echo "this is my first function which i am going to call twice" ;
}
tester(); ?>
<p> ************* here is some html **********</p>
<p> *** abd biw u will use html function again**** </p>
<?php tester(); 
function addNumber ($a, $b, $c)
{
    $total = $a + $b + $c;
    echo ("$a + $b + $c = $total ");
}
addNumber (5, 12, 15);
?>
</body>
</html>
