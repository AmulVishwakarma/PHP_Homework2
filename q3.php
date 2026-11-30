<?php
$conn = new mysqli('localhost','root','','emp_db');
if(! $conn){
echo'Database not connected';
}
$conn->query('create table if not exists employees (id int primary key auto_increment, name varchar(50), position varchar(50), salary float)');

$check = $conn->query('select id from employees');
if ($check->num_rows == 0) {
    $conn->query("insert into employees(name, position, salary) values
                    ('Tom', 'Sales', 20000),
                    ('Harry', 'Accounts', 30000),
                    ('Peter', 'IT', 40000)");
}
$result = $conn->query("select * from employees");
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
            <td>Position</td>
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