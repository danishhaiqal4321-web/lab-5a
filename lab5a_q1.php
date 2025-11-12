<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1 - My Details</title>
</head>
<body>
<?php
    $name = "DANISH HAIQAL BIN SHAHREL ANUAR";
    $matric_number = "CI240030";
    $course = "Bachelor of Computer Science (Information Security) with Honours";
    $year_of_study = 3.5; 
    $address = "31, Jalan Sri Indah 2";
?>

    <h1>My Details</h1>
    <table border="1">
        <tr>
            <td>Name</td>
            <td><?php echo $name; ?></td>
        </tr>
        <tr>
            <td>Matric Number</td>
            <td><?php echo $matric_number; ?></td>
        </tr>
        <tr>
            <td>Course</td>
            <td><?php echo $course; ?></td>
        </tr>
        <tr>
            <td>Year of Study</td>
            <td><?php echo $year_of_study; ?></td>
        </tr>
        <tr>
            <td>Address</td>
            <td><?php echo $address; ?></td>
        </tr>
    </table>

</body>
</html>