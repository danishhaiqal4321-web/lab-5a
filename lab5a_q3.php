<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q3 - Area Calculation</title>
</head>
<body>

<?php
    function calculateArea($width, $height) {
        $area = $width * $height;
        return $area;
    }
    $width_val = 6;
    $height_val = 3;
    $result_area = calculateArea($width_val, $height_val);
?>

    <p style="font-size: 20px; font-weight: bold;">
        The area of a rectangle with a width of <?php echo $width_val; ?> and height of <?php echo $height_val; ?> is <?php echo $result_area; ?>
    </p>

</body>
</html>