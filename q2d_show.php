<?php
include 'q1_db.php';
$result = $conn->query('select * from employees');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees' Records</title>
</head>
<body>
    <table border="1" cellpadding="20" style="background: linear-gradient(lightblue, red)">
        <tr>
            <td>ID</td>
            <td>Name</td>
            <td>Job Title</td>
            <td>Salary</td>
        </tr>
        <?php
        while ($row = $result->fetch_assoc()){
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['name'] ?></td>
            <td><?php echo $row['position'] ?></td>
            <td><?php echo $row['salary'] ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>